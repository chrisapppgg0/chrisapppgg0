<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{

    public function register(): void
    {
        //
    }


    public function boot(): void
    {
        // 1. ADMIN
        Gate::define('admin', function($user){
            return $user->role === 'admin';
        });

        // 2. VENDOR
        Gate::define('vendor', function($user){
            return $user->role === 'vendor';
        });

        // 3. USER
        Gate::define('user', function($user){
            return $user->role === 'user';
        });

        // 1. ADMIN and VENDOR
        Gate::define('admin_and_vendor', function($user){
            return ($user->role === 'admin' || $user->role === 'vendor');
        });
    }
}
