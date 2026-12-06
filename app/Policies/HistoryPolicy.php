<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\Role;
use App\Models\History;
use App\Models\User;

/**
 * Admin and staff read every record, and a customer or distributor reads their own. Admin and staff write; the admin
 * changes any record, a staff member only the ones they created.
 */
class HistoryPolicy
{
    public function viewAny(User $actor): bool
    {
        return true;
    }

    public function view(User $actor, History $history): bool
    {
        return $actor->role->usesStaffArea() || $history->customer_id === $actor->id;
    }

    public function create(User $actor): bool
    {
        return $actor->role->usesStaffArea();
    }

    public function update(User $actor, History $history): bool
    {
        return $this->owns($actor, $history);
    }

    public function delete(User $actor, History $history): bool
    {
        return $this->owns($actor, $history);
    }

    private function owns(User $actor, History $history): bool
    {
        return $actor->role === Role::Admin
            || ($actor->role === Role::Staff && $history->created_by === $actor->id);
    }
}
