<?php

declare(strict_types=1);

namespace Liberu\Analytics\Core\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Liberu\Foundation\Organizations\Traits\IsTenantModel;

class DashboardWidget extends Model
{
    use HasFactory;
    use IsTenantModel;

    protected $fillable = [
        'user_id',
        'widget_type',
        'position',
        'settings',
    ];

    protected $casts = [
        'settings' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
