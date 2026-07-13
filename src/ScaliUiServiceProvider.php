<?php

namespace Scali\Ui;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class ScaliUiServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/scali-ui.php', 'scali-ui');
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'scali-ui');
        Blade::anonymousComponentPath(__DIR__.'/../resources/views/components', 'scali');

        $this->publishes([
            __DIR__.'/../config/scali-ui.php' => config_path('scali-ui.php'),
        ], 'scali-ui-config');

        $this->publishes([
            __DIR__.'/../resources/views' => resource_path('views/vendor/scali-ui'),
        ], 'scali-ui-views');

        $this->publishes([
            __DIR__.'/../resources/dist' => public_path('vendor/scali-ui'),
        ], 'scali-ui-assets');
    }
}
