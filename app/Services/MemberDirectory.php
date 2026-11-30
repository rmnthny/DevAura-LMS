<?php

namespace App\Services;

use App\Models\LibraryMember;
use App\Models\User;
use App\Support\Like;
use App\Support\Rbac;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MemberDirectory
{
    public const FILTERABLE_STATUSES = [
        User::STATUS_ACTIVE,
        User::STATUS_PENDING,
        User::STATUS_INACTIVE,
        User::STATUS_LOCKED,
    ];

    public function __construct(
        private MemberProfileService $profiles,
        private LibraryAlerts $alerts,
    ) {}

    public function search(string $search, ?string $roleFilter, ?string $statusFilter): LengthAwarePaginator
    {
        return LibraryMember::with(['user.roles', 'user.personnel.department'])->whereHas('user')
            // Faculty use 7-digit DepEd IDs; students use 12-digit LRNs.
            ->when(in_array($roleFilter, [LibraryMember::ROLE_STUDENT, LibraryMember::ROLE_FACULTY], true),
                fn ($q) => $q->whereHas('user', fn ($u) => $u->where('reference_number', 'like',
                    str_repeat('_', $roleFilter === LibraryMember::ROLE_FACULTY ? 7 : 12))))
            ->when(in_array($statusFilter, self::FILTERABLE_STATUSES, true),
                fn ($q) => $q->whereHas('user', fn ($u) => $u->where('account_status', $statusFilter)))
            ->when($search !== '', function ($q) use ($search) {
                foreach (preg_split('/\s+/u', $search, -1, PREG_SPLIT_NO_EMPTY) as $term) {
                    $pattern = Like::contains($term);
                    $q->where(function ($member) use ($term, $pattern) {
                        $member->whereAny(['last_name', 'first_name'], 'like', $pattern)
                            ->orWhereHas('user', fn ($user) => $user
                                ->whereAny(['username', 'reference_number', 'user_qr_value', 'email'], 'like', $pattern));

                        if (preg_match('/\A\p{L}\p{M}*\.?\z/u', $term)) {
                            $initial = rtrim($term, '.');
                            $member->orWhereIn('middle_initial', [$initial, $initial.'.']);
                        }
                    });
                }
            })
            ->latest('member_id')
            ->paginate(15)
            ->withQueryString();
    }

    public function archived(string $search): LengthAwarePaginator
    {
        $pattern = Like::contains($search);

        return LibraryMember::onlyTrashed()
            ->with(['user' => fn ($q) => $q->withTrashed()])
            ->when($search !== '', fn ($q) => $q->where(fn ($w) => $w
                ->whereAny(['last_name', 'first_name'], 'like', $pattern)
                ->orWhereHas('user', fn ($u) => $u->withTrashed()
                    ->whereAny(['reference_number', 'user_qr_value'], 'like', $pattern))))
            ->latest('deleted_at')
            ->paginate(15)
            ->withQueryString();
    }

    public function update(LibraryMember $member, array $data): LibraryMember
    {
        if ($member->user->hasAnyRole(Rbac::PERSONNEL_ROLES) && $member->member_role !== $data['member_role']) {
            throw ValidationException::withMessages([
                'member_role' => 'Remove the personnel role before changing the membership type.',
            ]);
        }

        DB::transaction(function () use ($member, $data): void {
            $member = LibraryMember::lockForUpdate()->findOrFail($member->getKey());
            $user = $member->user()->lockForUpdate()->first();
            if ($user) {
                $user->email = $data['email'];
                $user->reference_number = $data['reference_number'];
                if (! empty($data['account_status']) && $user->account_status !== User::STATUS_PENDING
                    && ! $user->hasRole(Rbac::SUPERADMIN)) {
                    $user->account_status = $data['account_status'];
                }
                $previousDepartment = $user->personnel?->department_id;
                $user->save();
                $updatedMember = $this->profiles->save($user, $data);

                // Only sync base member roles so profile edits never strip an active staff or admin assignment.
                $currentRole = $user->getRoleNames()->first();
                if (in_array($currentRole, Rbac::MEMBER_ROLES, true)) {
                    $user->syncRoles([strtolower($data['member_role'])]);
                }
                if ($user->wasChanged(['email', 'reference_number', 'account_status']) || $updatedMember->wasChanged()
                    || $previousDepartment !== $user->personnel()->first()?->department_id) {
                    $this->alerts->accountUpdated($user, 'Your library membership information was updated.');
                }
            }
        });

        return $member->refresh();
    }
}
