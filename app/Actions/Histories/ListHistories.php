<?php

declare(strict_types=1);

namespace App\Actions\Histories;

use App\Enums\Role;
use App\Models\History;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ListHistories
{
    /**
     * @param  User  $viewer  A customer or distributor only gets their own records; admin and staff get the records of one kind of account ($ownerRole), optionally for one account.
     * @return LengthAwarePaginator<int, History>
     */
    public function execute(User $viewer, ?Role $ownerRole, string $search, ?int $customerId, ?int $typeId): LengthAwarePaginator
    {
        $term = '%'.addcslashes(trim($search), '%_\\').'%';
        $staff = $viewer->role->usesStaffArea();

        return History::query()
            ->with(['customer:id,name,role', 'creator:id,name', 'type'])
            ->withCount(['questions', 'files'])
            ->when(trim($search) !== '', fn ($query) => $query->where(
                fn ($match) => $match->where('title', 'like', $term)
                    ->orWhere('description', 'like', $term)
                    ->orWhereHas('customer', fn ($customer) => $customer->where('name', 'like', $term)),
            ))
            ->when(! $staff, fn ($query) => $query->where('customer_id', $viewer->id))
            ->when($staff ? $ownerRole : null, fn ($query, Role $role) => $query->whereHas('customer', fn ($customer) => $customer->where('role', $role->value)))
            ->when($staff && $customerId !== null, fn ($query) => $query->where('customer_id', $customerId))
            ->when($typeId, fn ($query, int $typeId) => $query->where('history_type_id', $typeId))
            ->orderByDesc('occurred_at')
            ->orderByDesc('id')
            ->paginate(15);
    }
}
