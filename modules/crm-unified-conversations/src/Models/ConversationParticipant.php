<?php

declare(strict_types=1);

namespace Liberu\CRM\UnifiedConversations\Models;

use Illuminate\Database\Eloquent\Model;
use Liberu\Foundation\Organizations\Traits\IsTenantModel;

final class ConversationParticipant extends Model
{
    use IsTenantModel;

    protected $table = 'crm_conversation_participants';

    protected $fillable = ['team_id', 'conversation_id', 'identity', 'name', 'role'];
}
