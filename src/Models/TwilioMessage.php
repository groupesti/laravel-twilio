<?php

declare(strict_types=1);

namespace Twilio\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Twilio\Concerns\HasUuid;
use Twilio\Database\Factories\TwilioMessageFactory;

/**
 * SMS/MMS message sent or received via Twilio.
 *
 * @method static count()
 * @method static where(string $string, string $string1)
 */
class TwilioMessage extends Model
{
    use HasFactory;
    use HasUuid;
    use SoftDeletes;

    /** @var list<string> */
    protected $fillable = [
        'twilio_conversation_id',
        'twilio_sid',
        'account_sid',
        'message_service_sid',
        'channel',
        'from',
        'to',
        'body',
        'num_segments',
        'num_media',
        'direction',
        'status',
        'uri',
        'subresource_uris',
        'price',
        'price_unit',
        'api_version',
        'error_code',
        'error_message',
        'raw_payload',
        'sent_at',
        'delivered_at',
    ];

    protected $table = 'twilio_messages';

    protected static function newFactory(): TwilioMessageFactory
    {
        return TwilioMessageFactory::new();
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'num_segments' => 'integer',
            'num_media' => 'integer',
            'subresource_uris' => 'array',
            'raw_payload' => 'json',
            'price' => 'decimal:2',
            'error_code' => 'integer',
            'sent_at' => 'datetime',
            'delivered_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(TwilioConversation::class, 'twilio_conversation_id');
    }

    public function media(): HasMany
    {
        return $this->hasMany(TwilioMedia::class, 'twilio_message_id');
    }
}
