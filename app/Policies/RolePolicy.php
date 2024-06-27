<?php

namespace App\Policies;

use App\Models\Role;
use App\Models\User;

class RolePolicy
{
    public function notPrimary(User $user, Role $role)
    {
        return ! $role->is_primary;
    }
}
