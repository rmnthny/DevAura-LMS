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
