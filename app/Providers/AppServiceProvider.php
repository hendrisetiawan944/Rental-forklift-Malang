<?php

namespace App\Providers;

use App\Models\ContactMessage;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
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
        Carbon::setLocale('id');
        Paginator::useTailwind();

        View::composer('layouts.admin', function ($view) {
            $unreadCount = 0;
            try {
                if (Schema::hasTable('contact_messages')) {
                    $unreadCount = ContactMessage::where('is_read', false)->count();
                }
            } catch (\Throwable $e) {
                $unreadCount = 0;
            }
            $view->with('unreadMessagesCount', $unreadCount);
        });
    }
}
