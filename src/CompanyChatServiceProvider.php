<?php

namespace SabbirAhmed\CompanyChat;

use Illuminate\Support\ServiceProvider;

class CompanyChatServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__ . '/routes/web.php');
        $this->loadMigrationsFrom(__DIR__ . '/database/migrations');
        $this->loadViewsFrom(__DIR__ . '/resources/views', 'companychat');

        $this->publishes([
            __DIR__ . '/resources/views' => resource_path('views/vendor/companychat'),
        ], 'companychat-views');
    }

    public function register(): void
    {
        //
    }
}
