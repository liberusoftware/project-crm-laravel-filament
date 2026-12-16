<?php

declare(strict_types=1);

namespace Liberu\CRM\MobileMessagingFilament;

use Illuminate\Support\ServiceProvider;

final class MobileMessagingFilamentServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(MobileMessagingFilamentPlugin::class);
    }
}
