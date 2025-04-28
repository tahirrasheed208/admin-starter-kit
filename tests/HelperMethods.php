<?php

namespace Tests;

use App\Models\Role;
use App\Models\User;

trait HelperMethods
{
    public function adminUser()
    {
        Role::updateOrCreate(
            ['name' => 'Super Admin', 'guard_name' => 'web'],
            ['name' => 'Super Admin']
        );

        $user = User::factory()->create();
        $user->syncRoles(['Super Admin']);

        return User::find($user->id);
    }
}
