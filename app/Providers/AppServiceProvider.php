<?php

namespace App\Providers;

use App\Models\ContactMessage;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (
            $this->app->environment('production')
            || request()->isSecure()
            || request()->header('x-forwarded-proto') === 'https'
            || (bool) getenv('VERCEL')
        ) {
            URL::forceScheme('https');
        }

        Carbon::setLocale('id');
        Paginator::useTailwind();

        View::composer('layouts.admin', function ($view) {
            if ($view->offsetExists('unreadMessagesCount')) {
                return;
            }
            $unreadCount = 0;
            try {
                $unreadCount = ContactMessage::where('is_read', false)->count();
            } catch (\Throwable) {
                $unreadCount = 0;
            }
            $view->with('unreadMessagesCount', $unreadCount);
        });
    }
}
