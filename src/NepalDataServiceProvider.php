<?php

declare(strict_types=1);

namespace Kodefarmers\NepalData;

use Illuminate\Support\ServiceProvider;

class NepalDataServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->registerResources();
    }

    public function register(): void {}

    /**
     * Register any bindings to the app.
     */
    protected function registerFacades(): void
    {
        $this->app->bind('NepalData', fn ($app) => new NepalData());
    }

    /**
     * Register the package resources.
     */
    private function registerResources(): void
    {
        $this->registerFacades();
    }
}
