<?php

namespace App\Providers;

use App\Services\ChatMessagingService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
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
        View::composer('layouts.partials.sidebar', function ($view): void {
            $user = Auth::user();
            $view->with('unreadChatCount', $user ? app(ChatMessagingService::class)->unreadCountFor($user) : 0);
        });
    }
}
