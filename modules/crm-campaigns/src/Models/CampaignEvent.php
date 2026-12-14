<?php

declare(strict_types=1);

namespace Liberu\CRM\Campaigns\Models;

use Illuminate\Database\Eloquent\Model;
use Liberu\Foundation\Organizations\Traits\IsTenantModel;

/** @property int $team_id @property int $campaign_id @property string $type @property float $value */
final class CampaignEvent extends Model
{
    use IsTenantModel;

    protected $table = 'crm_campaign_events';

    protected $guarded = [];

    protected function casts(): array
    {
        return ['value' => 'float', 'payload' => 'array'];
    }
}
