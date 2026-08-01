<?php

declare(strict_types=1);

namespace Twilio\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Twilio\Concerns\HasUuid;
use Twilio\Database\Factories\TwilioConversationFactory;

/**
 * Conversations SMS/WhatsApp Twilio regroupant les messages d'un même fil.
 */
class TwilioConversation extends Model
{
    use HasFactory;
    use HasUuid;
    use SoftDeletes;

    /** @var list<string> */
    protected $fillable = [
        'contact_phone',
        'twilio_number',
        'channel',
        'last_message_at',
        'metadata',
    ];

    /** @var list<string> */
    protected $hidden = [
        'metadata',
    ];

    protected $table = 'twilio_conversations';

    protected static function newFactory(): TwilioConversationFactory
    {
        return TwilioConversationFactory::new();
    }

    protected function casts(): array
    {
        return [
            'last_message_at' => 'datetime',
            'metadata' => 'json',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function messages(): HasMany
    {
        return $this->hasMany(TwilioMessage::class);
    }
}
