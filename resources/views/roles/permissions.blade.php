@extends('layouts.library')

@section('title', 'Role Permissions')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/modules/role-permissions.css') }}">
@endpush

@section('content')
@php
    $isLocked = ! $isMatrix && $selectedRole->name === \App\Support\Rbac::SUPERADMIN;
    $meta = $isMatrix
        ? ['label' => 'All Roles Matrix', 'summary' => 'Compare and edit permissions across all library roles side by side. Head Librarian stays locked.']
        : ($roleMeta[$selectedRole->name] ?? ['label' => ucfirst($selectedRole->name), 'summary' => '']);
    $totalPermissions = count(\App\Support\Rbac::PERMISSIONS);
    $affectedLabel = $isMatrix
        ? ($affectedCount === 1 ? '1 active account total' : "{$affectedCount} active accounts total")
        : ($affectedCount === 0
            ? 'No active accounts assigned'
            : ($affectedCount === 1 ? 'Affects 1 active account' : "Affects {$affectedCount} active accounts"));
    $shortRoleLabels = [
        \App\Support\Rbac::SUPERADMIN => 'Head Librarian',
        \App\Support\Rbac::ADMIN => 'Admin',
        \App\Support\Rbac::STAFF => 'Staff',
        \App\Support\Rbac::FACULTY => 'Faculty',
        \App\Support\Rbac::STUDENT => 'Student',
        \App\Support\Rbac::MAINTENANCE => 'Maintenance',
        \App\Support\Rbac::VISITOR => 'Visitor',
    ];
@endphp

<section class="rp-page">
    <header class="rp-header">
        <div class="rp-heading">
            <span class="rp-heading-icon" aria-hidden="true">
                <i class="bi bi-shield-lock"></i>
            </span>
            <div>
                <span class="rp-eyebrow">ACCESS CONTROL</span>
                <h1>Role Permissions</h1>
                <p>Configure the permission checklist for each library role. Changes take effect immediately.</p>
            </div>
        </div>
    </header>

    @if(session('status'))
        <div class="alert alert-success rp-alert" role="status">
            <i class="bi bi-check-circle" aria-hidden="true"></i>
            <span>{{ session('status') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger rp-alert" role="alert">
            <i class="bi bi-exclamation-circle" aria-hidden="true"></i>
            <div>
                <strong>Please review your selection.</strong>
                <ul class="mb-0 mt-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <nav class="rp-role-tabs" aria-label="Select role view">
        <a href="{{ route('roles.permissions.index', ['role' => 'all']) }}"
           class="rp-role-tab {{ $isMatrix ? 'is-active' : '' }}"
           @if($isMatrix) aria-current="page" @endif>
            <i class="bi bi-table" aria-hidden="true"></i>
            <span>All Roles Matrix</span>
        </a>

        @foreach($roles as $role)
            @php
                $tabLabel = $shortRoleLabels[$role->name] ?? ucfirst($role->name);
                $active = ! $isMatrix && $role->is($selectedRole);
            @endphp
            <a href="{{ route('roles.permissions.index', ['role' => $role->name]) }}"
               class="rp-role-tab {{ $active ? 'is-active' : '' }}"
               @if($active) aria-current="page" @endif>
                <span>{{ $tabLabel }}</span>
                <span class="rp-count" @if($active) id="rp-active-tab-count" @endif>
                    {{ $role->permissions->count() }}/{{ $totalPermissions }}
                </span>
            </a>
        @endforeach
    </nav>

    <section class="rp-card">
        <div class="rp-card-top">
            <div>
                <div class="rp-title-row">
                    <h2>{{ $meta['label'] }}</h2>
                    <span class="rp-affected-badge">
                        <i class="bi bi-people" aria-hidden="true"></i>
                        {{ $affectedLabel }}
                    </span>
                </div>
                <p>{{ $meta['summary'] }}</p>
            </div>

            <div class="rp-top-actions">
                @if($isMatrix)
                    <span class="rp-unsaved-badge" id="rp-matrix-unsaved" hidden aria-live="polite"></span>
                    <div class="rp-search-wrap">
                        <i class="bi bi-search" aria-hidden="true"></i>
                        <input
                            type="search"
                            id="rp-matrix-search"
                            class="form-control form-control-sm rp-search-input"
                            placeholder="Filter permissions..."
                            aria-label="Filter permissions"
                            autocomplete="off"
                        >
                    </div>
                @else
                    <span class="rp-live-count" aria-live="polite">
                        Selected: <strong id="rp-selected-count">{{ count($assigned) }}</strong> / {{ $totalPermissions }}
                    </span>
                @endif
                @if($isLocked)
                    <span class="rp-locked-badge">
                        <i class="bi bi-lock-fill" aria-hidden="true"></i>
                        Protected full access
                    </span>
                @endif
            </div>
        </div>

        @if($isMatrix)
            <form method="POST" action="{{ route('roles.permissions.matrix') }}" class="rp-form" id="rp-matrix-form">
                @csrf
                @method('PUT')

                <div class="rp-matrix-scroll">
                    <table class="rp-matrix-table">
                        <thead>
                            <tr>
                                <th scope="col" class="rp-matrix-perm-col">Permission</th>
                                @foreach($roles as $role)
                                    <th scope="col" class="rp-matrix-role-col">
                                        <span>{{ $shortRoleLabels[$role->name] ?? ucfirst($role->name) }}</span>
                                        @if($role->name === \App\Support\Rbac::SUPERADMIN)
                                            <i class="bi bi-lock-fill rp-col-lock" title="Locked" aria-hidden="true"></i>
                                        @endif
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($permissionGroups as $groupName => $items)
                                <tr class="rp-matrix-group-row" data-rp-group="{{ $loop->index }}">
                                    <th colspan="{{ $roles->count() + 1 }}" scope="colgroup">
                                        <button type="button" class="rp-group-toggle" data-rp-collapse="{{ $loop->index }}" aria-expanded="true">
                                            <i class="bi bi-chevron-down rp-chevron" aria-hidden="true"></i>
                                            <span>{{ $groupName }}</span>
                                            <span class="rp-group-size">{{ count($items) }}</span>
                                        </button>
                                    </th>
                                </tr>
                                @foreach($items as $permission => $description)
                                    <tr data-rp-perm-row="{{ $loop->parent->index }}" data-rp-search="{{ strtolower($groupName.' '.$description.' '.$permission) }}">
                                        <td class="rp-matrix-perm-cell">{{ $description }}</td>
                                        @foreach($roles as $role)
                                            @php
                                                $colLocked = $role->name === \App\Support\Rbac::SUPERADMIN;
                                                $checked = in_array($permission, $rolePermissionsMap[$role->name] ?? [], true);
                                            @endphp
                                            <td class="rp-matrix-check-cell">
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input rp-matrix-box"
                                                    name="matrix[{{ $role->name }}][]"
                                                    value="{{ $permission }}"
                                                    data-initial="{{ $checked ? '1' : '0' }}"
                                                    aria-label="{{ $description }} for {{ $roleMeta[$role->name]['label'] ?? $role->name }}"
                                                    @checked($checked)
                                                    @disabled($colLocked)
                                                >
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="rp-footer-actions rp-matrix-footer">
                    <div class="rp-confirm-field">
                        <label for="rp-matrix-password" class="form-label mb-1">
                            Confirm your Head Librarian password
                        </label>
                        <div class="rp-password-wrap">
                            <i class="bi bi-lock rp-input-icon" aria-hidden="true"></i>
                            <input
                                type="password"
                                id="rp-matrix-password"
                                name="current_password"
                                class="form-control rp-password-input @error('current_password') is-invalid @enderror"
                                placeholder="Enter current password"
                                autocomplete="current-password"
                                required
                            >
                            <button type="button" class="rp-eye-btn" data-rp-eye="rp-matrix-password" aria-label="Show password">
                                <i class="bi bi-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                        @error('current_password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="rp-footer-buttons">
                        <button
                            type="submit"
                            class="btn btn-outline-secondary"
                            formaction="{{ route('roles.permissions.matrix.reset') }}"
                            formmethod="POST"
                            id="rp-matrix-reset-btn"
                        >
                            <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                            Restore all defaults
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check2-square" aria-hidden="true"></i>
                            Save All Role Permissions
                        </button>
                    </div>
                </div>
            </form>
        @else
            <form method="POST" action="{{ route('roles.permissions.update', $selectedRole) }}" class="rp-form" id="rp-permissions-form">
                @csrf
                @method('PUT')

                <div class="rp-groups">
                    @foreach($permissionGroups as $groupName => $items)
                        <fieldset class="rp-group" @disabled($isLocked)>
                            <div class="rp-group-head">
                                <legend>{{ $groupName }}</legend>
                                @unless($isLocked)
                                    <div class="rp-group-actions">
                                        <button type="button" class="rp-group-btn" data-rp-toggle="all">Select all</button>
                                        <button type="button" class="rp-group-btn" data-rp-toggle="none">Clear</button>
                                    </div>
                                @endunless
                            </div>

                            <div class="rp-checklist">
                                @foreach($items as $permission => $description)
                                    @php
                                        $checked = in_array($permission, $assigned, true);
                                        $isDefault = in_array($permission, $defaults, true);
                                        $inputId = 'perm-'.str_replace('.', '-', $permission);
                                    @endphp
                                    <label class="rp-item {{ $checked ? 'is-checked' : '' }}" for="{{ $inputId }}">
                                        <input
                                            type="checkbox"
                                            id="{{ $inputId }}"
                                            name="permissions[]"
                                            value="{{ $permission }}"
                                            class="form-check-input rp-checkbox"
                                            @checked($checked)
                                            @disabled($isLocked)
                                        >
                                        <span class="rp-item-body">
                                            <span class="rp-item-title">
                                                <strong>{{ $description }}</strong>
                                                @if($isDefault)
                                                    <span class="rp-default-pill">Default</span>
                                                @endif
                                            </span>
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                    @endforeach
                </div>

                @unless($isLocked)
                    <div class="rp-footer-actions rp-matrix-footer">
                        <div class="rp-confirm-field">
                            <label for="rp-current-password" class="form-label mb-1">
                                Confirm your Head Librarian password
                            </label>
                            <div class="rp-password-wrap">
                                <i class="bi bi-lock rp-input-icon" aria-hidden="true"></i>
                                <input
                                    type="password"
                                    id="rp-current-password"
                                    name="current_password"
                                    class="form-control rp-password-input @error('current_password') is-invalid @enderror"
                                    placeholder="Enter current password"
                                    autocomplete="current-password"
                                    required
                                >
                                <button type="button" class="rp-eye-btn" data-rp-eye="rp-current-password" aria-label="Show password">
                                    <i class="bi bi-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                            @error('current_password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="rp-footer-buttons">
                            <button
                                type="submit"
                                class="btn btn-outline-secondary"
                                formaction="{{ route('roles.permissions.reset', $selectedRole) }}"
                                formmethod="POST"
                                id="rp-reset-btn"
                            >
                                <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                                Restore defaults
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check2-square" aria-hidden="true"></i>
                                Save permissions for {{ $meta['label'] }}
                            </button>
                        </div>
                    </div>
                @endunless
            </form>
        @endif
    </section>
</section>
@endsection

@push('scripts')
<script>
document.querySelectorAll('[data-rp-eye]').forEach((btn) => {
    btn.addEventListener('click', () => {
        const input = document.getElementById(btn.dataset.rpEye);
        const icon = btn.querySelector('i');
        if (!input) return;
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        if (icon) icon.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
    });
});
</script>
@if($isMatrix)
<script>
(() => {
    const search = document.getElementById('rp-matrix-search');
    const unsavedBadge = document.getElementById('rp-matrix-unsaved');
    const rows = Array.from(document.querySelectorAll('[data-rp-perm-row]'));
    const groups = Array.from(document.querySelectorAll('[data-rp-group]'));
    const toggles = Array.from(document.querySelectorAll('[data-rp-collapse]'));
    const boxes = Array.from(document.querySelectorAll('.rp-matrix-box:not(:disabled)'));
    const collapsed = new Set();

    function applyVisibility() {
        const q = (search?.value || '').trim().toLowerCase();
        const visibleGroups = new Set();
        rows.forEach((row) => {
            const groupId = row.dataset.rpPermRow;
            const match = q === '' || (row.dataset.rpSearch || '').includes(q);
            const isCollapsed = q === '' && collapsed.has(groupId);
            row.hidden = !match || isCollapsed;
            if (match) visibleGroups.add(groupId);
        });
        groups.forEach((group) => {
            group.hidden = !visibleGroups.has(group.dataset.rpGroup);
        });
    }

    search?.addEventListener('input', applyVisibility);

    toggles.forEach((btn) => {
        btn.addEventListener('click', () => {
            const id = btn.dataset.rpCollapse;
            if (collapsed.has(id)) {
                collapsed.delete(id);
                btn.setAttribute('aria-expanded', 'true');
            } else {
                collapsed.add(id);
                btn.setAttribute('aria-expanded', 'false');
            }
            applyVisibility();
        });
    });

    function syncUnsaved() {
        let changed = 0;
        boxes.forEach((box) => {
            const modified = (box.checked ? '1' : '0') !== box.dataset.initial;
            box.closest('.rp-matrix-check-cell')?.classList.toggle('is-modified', modified);
            if (modified) changed++;
        });
        if (!unsavedBadge) return;
        unsavedBadge.hidden = changed === 0;
        unsavedBadge.textContent = changed === 1 ? '1 unsaved change' : `${changed} unsaved changes`;
    }

    boxes.forEach((box) => box.addEventListener('change', syncUnsaved));

    const matrixForm = document.getElementById('rp-matrix-form');
    const matrixResetBtn = document.getElementById('rp-matrix-reset-btn');
    const matrixMethod = matrixForm?.querySelector('input[name="_method"]');
    matrixResetBtn?.addEventListener('click', () => {
        if (matrixMethod) matrixMethod.disabled = true;
    });
    matrixForm?.addEventListener('submit', (event) => {
        if (event.submitter !== matrixResetBtn && matrixMethod) {
            matrixMethod.disabled = false;
        }
    });
})();
</script>
@elseif(! $isLocked)
<script>
(() => {
    const form = document.getElementById('rp-permissions-form');
    if (!form) return;

    const total = {{ $totalPermissions }};
    const countEl = document.getElementById('rp-selected-count');
    const tabCountEl = document.getElementById('rp-active-tab-count');
    const resetBtn = document.getElementById('rp-reset-btn');
    const methodInput = form.querySelector('input[name="_method"]');

    function syncCounts() {
        const boxes = form.querySelectorAll('.rp-checkbox');
        let checked = 0;
        boxes.forEach((box) => {
            if (box.checked) checked++;
            box.closest('.rp-item')?.classList.toggle('is-checked', box.checked);
        });
        if (countEl) countEl.textContent = String(checked);
        if (tabCountEl) tabCountEl.textContent = `${checked}/${total}`;
    }

    form.addEventListener('change', (event) => {
        if (event.target.classList.contains('rp-checkbox')) {
            syncCounts();
        }
    });

    form.querySelectorAll('[data-rp-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const selectAll = button.dataset.rpToggle === 'all';
            button.closest('.rp-group')?.querySelectorAll('.rp-checkbox').forEach((box) => {
                box.checked = selectAll;
            });
            syncCounts();
        });
    });

    // Clear _method=PUT when submitting to the POST reset endpoint.
    resetBtn?.addEventListener('click', () => {
        if (methodInput) methodInput.disabled = true;
    });
    form.addEventListener('submit', (event) => {
        if (event.submitter !== resetBtn && methodInput) {
            methodInput.disabled = false;
        }
    });
})();
</script>
@endif
@endpush
