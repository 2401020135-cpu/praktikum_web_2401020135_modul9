<?php

namespace App\Providers;

use App\Models\User;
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
        // Gate = "satpam" yang mengembalikan true/false.
        // Kompleksitas pengecekan: O(1), hanya membandingkan satu atribut.
        Gate::define('kelola-dokumen', function (User $user): bool {
        return $user->role === 'admin';
        });
    }
}