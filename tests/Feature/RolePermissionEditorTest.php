<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\Rbac;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RolePermissionEditorTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_only_head_librarian_can_manage_role_permissions(): void
    {
        $staffRole = Role::findByName(Rbac::STAFF, 'web');

        foreach ([Rbac::ADMIN, Rbac::STAFF, Rbac::STUDENT] as $role) {
            $user = User::factory()->withRole($role)->create();
            $this->actingAs($user)->get(route('roles.permissions.index'))->assertForbidden();
            $this->put(route('roles.permissions.update', $staffRole), ['permissions' => ['books.view']])->assertForbidden();
            $this->post(route('roles.permissions.reset', $staffRole))->assertForbidden();
        }
    }

    public function test_head_librarian_can_update_and_reset_role_permissions_live(): void
    {
        $head = $this->headLibrarian();
        $staffRole = Role::findByName(Rbac::STAFF, 'web');
        $staffUser = User::factory()->student()->withRole(Rbac::STAFF)->create();

        $this->assertFalse($staffUser->can('reports.generate'));

        $this->actingAs($head)
            ->get(route('roles.permissions.index', ['role' => Rbac::STAFF]))
            ->assertOk()
            ->assertSee('Role Permissions')
            ->assertSee('Student Staff (Staff)')
            ->assertSee('Affects 1 active account');

        $this->put(route('roles.permissions.update', $staffRole), [
            'current_password' => 'wrong-password',
            'permissions' => ['books.view', 'reports.generate'],
        ])->assertSessionHasErrors('current_password');

        $this->put(route('roles.permissions.update', $staffRole), [
            'current_password' => 'password',
            'permissions' => ['books.view', 'reports.generate'],
        ])->assertRedirect(route('roles.permissions.index', ['role' => Rbac::STAFF]));

        $this->assertTrue($staffUser->fresh()->can('reports.generate'));
        $this->assertFalse($staffUser->fresh()->can('circulation.process'));
        $this->assertDatabaseHas('activity_log', [
            'log_name' => 'roles',
            'event' => 'permissions_updated',
            'subject_id' => $staffRole->getKey(),
        ]);

        $this->post(route('roles.permissions.reset', $staffRole), [
            'current_password' => 'password',
        ])->assertRedirect(route('roles.permissions.index', ['role' => Rbac::STAFF]));

        $this->assertFalse($staffUser->fresh()->can('reports.generate'));
        $this->assertTrue($staffUser->fresh()->can('circulation.process'));
    }

    public function test_reseeding_preserves_saved_role_grants_and_repairs_superadmin_defaults(): void
    {
        $staff = Role::findByName(Rbac::STAFF, 'web');
        $student = Role::findByName(Rbac::STUDENT, 'web');
        $superadmin = Role::findByName(Rbac::SUPERADMIN, 'web');

        $this->actingAs($this->headLibrarian())
            ->putJson(route('roles.permissions.update', $staff), [
                'current_password' => 'password',
                'permissions' => ['reports.generate'],
            ])->assertOk();

        $student->syncPermissions([]);
        $superadmin->revokePermissionTo('books.view');

        $this->seed(DatabaseSeeder::class);

        $this->assertSame(['reports.generate'], $staff->fresh()->permissions->pluck('name')->all());
        $this->assertTrue($student->fresh()->permissions->isEmpty());
        $this->assertEqualsCanonicalizing(
            Rbac::rolePermissions()[Rbac::SUPERADMIN],
            $superadmin->fresh()->permissions->pluck('name')->all(),
        );
    }

    public function test_individual_role_edits_are_limited_to_supported_web_roles(): void
    {
        $this->actingAs($this->headLibrarian());

        foreach ([
            ['name' => 'outside-library-roles', 'guard_name' => 'web'],
            ['name' => Rbac::STAFF, 'guard_name' => 'other'],
        ] as $attributes) {
            $role = Role::create($attributes);

            $this->putJson(route('roles.permissions.update', $role), [
                'current_password' => 'password',
                'permissions' => ['books.view'],
            ])->assertNotFound();
            $this->postJson(route('roles.permissions.reset', $role), [
                'current_password' => 'password',
            ])->assertNotFound();
            $this->assertTrue($role->fresh()->permissions->isEmpty());
        }
    }

    public function test_matrix_updates_supported_roles_and_skips_audit_entries_for_reordered_grants(): void
    {
        $this->actingAs($this->headLibrarian());
        $admin = Role::findByName(Rbac::ADMIN, 'web');
        $staff = Role::findByName(Rbac::STAFF, 'web');
        $matrix = Rbac::rolePermissions();
        unset($matrix[Rbac::SUPERADMIN]);
        $matrix[Rbac::ADMIN] = ['books.view'];
        $matrix[Rbac::STAFF] = array_reverse($matrix[Rbac::STAFF]);

        $this->putJson(route('roles.permissions.matrix'), [
            'current_password' => 'password',
            'matrix' => $matrix,
        ])->assertOk();

        $this->assertSame(['books.view'], $admin->fresh()->permissions->pluck('name')->all());
        $this->assertDatabaseHas('activity_log', ['event' => 'permissions_updated', 'subject_id' => $admin->getKey()]);
        $this->assertDatabaseMissing('activity_log', ['event' => 'permissions_updated', 'subject_id' => $staff->getKey()]);
        $this->assertEqualsCanonicalizing(
            Rbac::rolePermissions()[Rbac::STAFF],
            $staff->fresh()->permissions->pluck('name')->all(),
        );

        $this->postJson(route('roles.permissions.matrix.reset'), [
            'current_password' => 'password',
        ])->assertOk();
        $this->assertEqualsCanonicalizing(
            Rbac::rolePermissions()[Rbac::ADMIN],
            $admin->fresh()->permissions->pluck('name')->all(),
        );
    }

    public function test_partial_matrix_requests_preserve_omitted_roles(): void
    {
        $head = $this->headLibrarian();
        $staff = Role::findByName(Rbac::STAFF, 'web');
        $student = Role::findByName(Rbac::STUDENT, 'web');
        $studentGrants = $student->permissions->pluck('name')->all();
        $password = ['current_password' => 'password'];

        $this->actingAs($head)->putJson(route('roles.permissions.matrix'), $password)
            ->assertUnprocessable()->assertJsonValidationErrors('matrix');
        $this->putJson(route('roles.permissions.matrix'), $password + ['matrix' => [Rbac::SUPERADMIN => []]])
            ->assertUnprocessable()->assertJsonValidationErrors('matrix');
        $this->putJson(route('roles.permissions.matrix'), $password + ['matrix' => [Rbac::STAFF => []]])
            ->assertOk();

        $this->assertEmpty($staff->fresh()->permissions);
        $this->assertEqualsCanonicalizing($studentGrants, $student->fresh()->permissions->pluck('name')->all());
    }

    public function test_superadmin_role_permissions_cannot_be_modified_or_reset(): void
    {
        $head = $this->headLibrarian();
        $superadminRole = Role::findByName(Rbac::SUPERADMIN, 'web');

        $this->actingAs($head)
            ->put(route('roles.permissions.update', $superadminRole), ['permissions' => ['books.view']])
            ->assertForbidden();

        $this->post(route('roles.permissions.reset', $superadminRole))->assertForbidden();
    }
}
