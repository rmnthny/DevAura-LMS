<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Rbac;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionController extends Controller
{
    public const ROLE_META = [
        Rbac::SUPERADMIN => ['label' => 'Head Librarian (Superadmin)', 'summary' => 'Full system access. Locked so the Head Librarian cannot lose control.'],
        Rbac::ADMIN => ['label' => 'Assigned Teacher (Admin)', 'summary' => 'Manages books, members, student staff schedules, reports, and audit trail.'],
        Rbac::STAFF => ['label' => 'Student Staff (Staff)', 'summary' => 'Handles attendance monitoring, circulation, and catalog lookup.'],
        Rbac::FACULTY => ['label' => 'Faculty', 'summary' => 'Library member with borrowing, history, QR card, and profile access.'],
        Rbac::STUDENT => ['label' => 'Student', 'summary' => 'Library member with borrowing, history, QR card, and profile access.'],
        Rbac::MAINTENANCE => ['label' => 'Maintenance', 'summary' => 'Facility and system maintenance role with profile and own attendance access.'],
        Rbac::VISITOR => ['label' => 'Walk-In Visitor', 'summary' => 'Guest role used for walk-in attendance logging.'],
    ];

    public const PERMISSION_GROUPS = [
        'Catalog & Inventory' => [
            'books.view' => 'View book catalog and lookup tables',
            'books.manage' => 'Add new books and run bulk book imports',
            'books.update' => 'Edit existing book copies and metadata',
            'books.delete' => 'Archive book copies',
            'books.qr' => 'Generate and print book QR labels',
            'inventory.audit' => 'Conduct individual inventory condition checks',
        ],
        'Circulation & Borrowing' => [
            'circulation.process' => 'Process staff-assisted book checkouts and returns',
            'borrow.self' => 'Borrow library books on own account',
            'history.own' => 'View personal borrowing transaction history',
        ],
        'Attendance' => [
            'attendance.time' => 'Record library Time In / Time Out',
            'attendance.view' => 'Monitor attendance logs and record assisted entries',
        ],
        'Members, Accounts & QR' => [
            'members.manage' => 'View and edit library member profiles',
            'members.delete' => 'Archive and permanently purge eligible members',
            'qr.own' => 'View own digital member QR ID card',
            'profile.update' => 'Update own personal info and password',
        ],
        'Personnel, Roles & Schedules' => [
            'personnel.manage' => 'View personnel records',
            'personnel.delete' => 'Archive personnel and linked accounts',
            'schedules.view-own' => 'View own assigned library shift schedule',
            'schedules.manage-staff' => 'Assign and manage Student Staff schedules',
            'schedules.manage-admin' => 'Assign and manage Admin (Teacher) schedules',
            'roles.manage' => 'Assign elevated roles and manage role permissions',
        ],
        'Reports, Audit & System' => [
            'reports.generate' => 'View Operational Reports and export PDF/Excel',
            'audit.view' => 'View and export the chronological Audit Trail',
            'system.maintain' => 'System and facility maintenance access',
        ],
    ];

    public function index(Request $request)
    {
        $roles = Role::with('permissions')
            ->where('guard_name', 'web')
            ->whereIn('name', array_keys(self::ROLE_META))
            ->get()
            ->sortBy(fn (Role $role) => array_search($role->name, array_keys(self::ROLE_META), true))
            ->values();

        $selectedName = $request->query('role', 'all');
        $isMatrix = $selectedName === 'all';
        $selectedRole = $isMatrix
            ? null
            : ($roles->firstWhere('name', $selectedName) ?? $roles->firstWhere('name', Rbac::ADMIN) ?? $roles->firstOrFail());
        $assigned = $selectedRole ? $selectedRole->permissions->pluck('name')->all() : [];
        $defaults = $selectedRole ? (Rbac::rolePermissions()[$selectedRole->name] ?? []) : [];
        $affectedCount = $selectedRole
            ? User::role($selectedRole->name)->where('account_status', User::STATUS_ACTIVE)->count()
            : User::where('account_status', User::STATUS_ACTIVE)->count();
        $rolePermissionsMap = $roles->mapWithKeys(fn (Role $role) => [
            $role->name => $role->permissions->pluck('name')->all(),
        ])->all();

        return view('roles.permissions', [
            'roles' => $roles,
            'isMatrix' => $isMatrix,
            'selectedRole' => $selectedRole,
            'assigned' => $assigned,
            'defaults' => $defaults,
            'affectedCount' => $affectedCount,
            'rolePermissionsMap' => $rolePermissionsMap,
            'roleMeta' => self::ROLE_META,
            'permissionGroups' => self::PERMISSION_GROUPS,
        ]);
    }

    public function updateMatrix(Request $request)
    {
        $editableNames = array_diff(array_keys(self::ROLE_META), [Rbac::SUPERADMIN]);
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'matrix' => ['required', 'array:'.implode(',', $editableNames)],
            'matrix.*' => ['array'],
            'matrix.*.*' => ['string', Rule::in(Rbac::PERMISSIONS)],
        ]);

        $matrix = $data['matrix'];

        DB::transaction(function () use ($request, $matrix): void {
            // An unchecked role in the full browser form is omitted from the submission.
            $roles = $this->editableRoles()->when($request->isJson(), fn ($roles) => $roles->whereIn('name', array_keys($matrix)));
            foreach ($roles->lockForUpdate()->get() as $role) {
                $next = array_values(array_unique($matrix[$role->name] ?? []));
                $previous = $role->permissions()->pluck('name')->all();
                if (count($next) === count($previous) && array_diff($next, $previous) === []) {
                    continue;
                }
                $role->syncPermissions($next);
                activity('roles')
                    ->causedBy($request->user())
                    ->performedOn($role)
                    ->event('permissions_updated')
                    ->withProperties([
                        'role' => $role->name,
                        'added' => array_values(array_diff($next, $previous)),
                        'removed' => array_values(array_diff($previous, $next)),
                    ])
                    ->log("Updated permissions for role {$role->name}");
            }
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $message = $request->isJson() ? 'Saved permissions for the submitted roles.' : 'Saved permissions across all editable roles.';

        return $request->expectsJson()
            ? response()->json(['message' => $message])
            : to_route('roles.permissions.index', ['role' => 'all'])->with('status', $message);
    }

    public function resetMatrix(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
        ]);

        $defaults = Rbac::rolePermissions();

        DB::transaction(function () use ($request, $defaults): void {
            foreach ($this->editableRoles()->lockForUpdate()->get() as $role) {
                $role->syncPermissions($defaults[$role->name] ?? []);
                activity('roles')
                    ->causedBy($request->user())
                    ->performedOn($role)
                    ->event('permissions_reset')
                    ->withProperties(['role' => $role->name])
                    ->log("Reset permissions for role {$role->name} to defaults");
            }
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $message = 'Restored default permissions for all editable roles.';

        return $request->expectsJson()
            ? response()->json(['message' => $message])
            : to_route('roles.permissions.index', ['role' => 'all'])->with('status', $message);
    }

    public function update(Request $request, Role $role)
    {
        abort_unless($role->guard_name === 'web' && isset(self::ROLE_META[$role->name]), 404);
        abort_if($role->name === Rbac::SUPERADMIN, 403, 'Head Librarian permissions are locked to prevent account lockout.');

        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::in(Rbac::PERMISSIONS)],
        ]);

        $next = array_values(array_unique($data['permissions'] ?? []));

        DB::transaction(function () use ($request, $role, $next): void {
            $role = $this->editableRoles()->lockForUpdate()->findOrFail($role->getKey());
            $previous = $role->permissions()->pluck('name')->all();
            $role->syncPermissions($next);
            activity('roles')
                ->causedBy($request->user())
                ->performedOn($role)
                ->event('permissions_updated')
                ->withProperties([
                    'role' => $role->name,
                    'added' => array_values(array_diff($next, $previous)),
                    'removed' => array_values(array_diff($previous, $next)),
                ])
                ->log("Updated permissions for role {$role->name}");
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $label = self::ROLE_META[$role->name]['label'] ?? ucfirst($role->name);
        $message = "Saved permissions for {$label}.";

        return $request->expectsJson()
            ? response()->json(['message' => $message, 'permissions' => $next])
            : to_route('roles.permissions.index', ['role' => $role->name])->with('status', $message);
    }

    public function reset(Request $request, Role $role)
    {
        abort_unless($role->guard_name === 'web' && isset(self::ROLE_META[$role->name]), 404);
        abort_if($role->name === Rbac::SUPERADMIN, 403, 'Head Librarian permissions are always at full default access.');

        $request->validate([
            'current_password' => ['required', 'current_password'],
        ]);

        $defaults = Rbac::rolePermissions()[$role->name] ?? [];

        DB::transaction(function () use ($request, $role, $defaults): void {
            $role = $this->editableRoles()->lockForUpdate()->findOrFail($role->getKey());
            $role->syncPermissions($defaults);
            activity('roles')
                ->causedBy($request->user())
                ->performedOn($role)
                ->event('permissions_reset')
                ->withProperties(['role' => $role->name])
                ->log("Reset permissions for role {$role->name} to defaults");
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $label = self::ROLE_META[$role->name]['label'] ?? ucfirst($role->name);
        $message = "Restored default permissions for {$label}.";

        return $request->expectsJson()
            ? response()->json(['message' => $message, 'permissions' => $defaults])
            : to_route('roles.permissions.index', ['role' => $role->name])->with('status', $message);
    }

    private function editableRoles(): Builder
    {
        return Role::query()->where('guard_name', 'web')
            ->whereIn('name', array_keys(self::ROLE_META))
            ->where('name', '<>', Rbac::SUPERADMIN)
            ->orderBy((new Role)->getKeyName());
    }
}
