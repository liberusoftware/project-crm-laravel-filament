<?php

declare(strict_types=1);

namespace Liberu\CRM\MobileMessagingFilament;

use Filament\Contracts\Plugin;
use Filament\Panel;
use Liberu\CRM\MobileMessagingFilament\Resources\MessagingCampaignResource;
use Liberu\CRM\MobileMessagingFilament\Resources\WhatsAppNumberResource;

final class MobileMessagingFilamentPlugin implements Plugin
{
    public static function make(): self
    {
        return new self();
    }

    public function getId(): string
    {
        return 'crm-mobile-messaging';
    }

    public function register(Panel $panel): void
    {
        $panel->resources([
            MessagingCampaignResource::class,
            WhatsAppNumberResource::class,
        ]);
    }

    public function boot(Panel $panel): void {}
}
