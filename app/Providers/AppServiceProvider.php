<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Share data notifikasi ke semua view
        view()->composer('*', function ($view) {
            if (auth()->check()) {
                $notifications = \App\Models\Notification::where('user_id', auth()->id())
                    ->where('is_read', false)
                    ->latest()
                    ->take(5)
                    ->get();

                $view->with('unreadNotifications', $notifications);
                $view->with('unreadCount', $notifications->count());
            }
        });
    }
}
