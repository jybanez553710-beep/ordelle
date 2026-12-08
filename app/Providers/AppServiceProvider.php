<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::composer('layouts.app', function ($view) {
            if (auth()->check()) {
                $view->with('notifications', DB::table('user_notifications')->orderBy('created_at', 'desc')->take(5)->get());
                $view->with('unreadCount', DB::table('user_notifications')->where('is_read', false)->count());
            }
        });
    }
}