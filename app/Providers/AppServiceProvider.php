<?php

namespace App\Providers;

use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        View::composer('layouts.app', function ($view) {
            if (Auth::check()) {
                $view->with([
                    'globalPendingPeminjaman' => Peminjaman::where('status', 'pending')->count(),
                    'globalPendingUsers' => User::where('is_approved', false)->count(),
                ]);
            }
        });
    }
}
