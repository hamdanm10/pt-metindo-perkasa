<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\Role;
use App\Models\User;

class LandingTextPolicy
{
    public function update(User $actor): bool
    {
        return $actor->role === Role::Admin;
    }
}
