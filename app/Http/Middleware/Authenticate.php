<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    protected function redirectTo(Request $request): ?string
    {
        if ($request->expectsJson()) {
            return null;
        }

        if ($request->is('academy/*')) {
            return route('academy.login');
        }

        if ($request->is('admin/*')) {
            return route('admin.login');
        }

        return route('login');
    }
}