<?php

namespace App\Http\Controllers;

use App\Models\User;

abstract class Controller
{
    protected function redirectPathFor(User $user): string
    {
        return $user->isAdmin() ? '/admin' : route('account.index', absolute: false);
    }
}
