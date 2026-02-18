<?php

namespace App\Support;

use App\Models\User;

class UserHomeRoute
{
    public static function resolve(User $user): string
    {
        return route('dashboard');
    }
}
