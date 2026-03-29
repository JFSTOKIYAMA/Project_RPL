<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        if (!$request->expectsJson()) {
            if ($request->is('pengguna/*') || $request->routeIs('pengguna.*') || $request->routeIs('hp.index.*') || $request->routeIs('peminjaman.*') || $request->routeIs('rentals.*')) {
                return route('pengguna.login');
            }
            // Admin routes
            if ($request->routeIs('hp.create.*') || $request->routeIs('hp.manage') || $request->routeIs('hp.edit') || $request->routeIs('admin.*')) {
                return route('login');
            }
            return route('login');
        }
        return null;
    }
}
