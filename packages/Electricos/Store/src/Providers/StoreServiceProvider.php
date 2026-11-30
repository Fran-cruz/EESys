<?php

namespace Electricos\Store\Providers;

use Illuminate\Support\ServiceProvider;

class StoreServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../Routes/web.php');
        $this->loadRoutesFrom(__DIR__.'/../Routes/api.php');
        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'electricos');
        $this->loadTranslationsFrom(__DIR__.'/../Resources/lang', 'electricos');
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');
    }
}
