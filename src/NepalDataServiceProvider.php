<?php

declare(strict_types=1);

namespace KodeFarmers\NepalData;

use Illuminate\Support\ServiceProvider;

final class NepalDataServiceProvider extends ServiceProvider
{
    /** Share the core service and its lazily loaded data across Laravel consumers. */
    public function register(): void
    {
        $this->app->singleton(NepalData::class);
    }
}
