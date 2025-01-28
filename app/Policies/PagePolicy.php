<?php

namespace App\Policies;

use App\Models\Page;
use App\Models\User;

class PagePolicy
{
    public function canDelete(User $user, Page $page)
    {
        return ! $page->is_default;
    }
}
