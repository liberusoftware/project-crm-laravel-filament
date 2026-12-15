<?php

declare(strict_types=1);

namespace Liberu\CRM\MarketingResources;

use Illuminate\Support\ServiceProvider;
use Liberu\CRM\MarketingResources\Console\Commands\PublishScheduledPosts;
use Liberu\CRM\MarketingResources\Console\Commands\UpdatePostAnalytics;

final class MarketingResourcesServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');

        if ($this->app->runningInConsole()) {
            $this->commands([
                PublishScheduledPosts::class,
                UpdatePostAnalytics::class,
            ]);
        }
    }
}
