<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema; // Ensure this line is present
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Pagination\Paginator;
class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    
    {
         Gate::define('admin', fn (User $user) => $user->role === 'admin');
        // Force the maximum length globally
        Schema::defaultStringLength(191);
        Paginator::useBootstrapFive();
    }
}
