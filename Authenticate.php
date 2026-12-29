<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    protected function redirectTo($request)
    {
        if (! $request->expectsJson()) {
            if (! $request->is('admin', 'admin/*')) {
                $request->session()->flash('status', 'Please sign in to continue. New here? Create a free account to browse the catalogue.');
            }

            return $request->is('admin', 'admin/*') ? route('admin.login') : route('login');
        }
    }
}
