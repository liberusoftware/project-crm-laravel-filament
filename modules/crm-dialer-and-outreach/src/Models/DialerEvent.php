<?php

declare(strict_types=1);

namespace Liberu\CRM\DialerAndOutreach\Models;

use Illuminate\Database\Eloquent\Model;
use Liberu\Foundation\Organizations\Traits\IsTenantModel;

/** @property int $team_id @property int $call_id @property string $event */
final class DialerEvent extends Model
{
    use IsTenantModel;

    protected $table = 'crm_dialer_events';

    protected $guarded = [];

    protected function casts(): array
    {
        return ['metadata' => 'array', 'occurred_at' => 'datetime'];
    }
}
