<?php

namespace Liberu\Analytics\Core;

use Illuminate\Support\ServiceProvider;
use Liberu\Analytics\Contracts\AnalyticsDestinationRegistry;
use Liberu\Analytics\Core\Http\Livewire\Dashboard;
use Liberu\Analytics\Core\Http\Livewire\ReportCustomizer;
use Liberu\Analytics\Core\Support\DestinationRegistry;
use Livewire\Livewire;

final class AnalyticsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(DestinationRegistry::class);
        $this->app->alias(DestinationRegistry::class, AnalyticsDestinationRegistry::class);
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');

        if (class_exists(Livewire::class)) {
            Livewire::component('dashboard', Dashboard::class);
            Livewire::component('report-customizer', ReportCustomizer::class);
        }
    }
}
