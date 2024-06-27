<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function notPrimary(User $logged_user, User $user)
    {
        return $user->id !== 1;
    }
}
