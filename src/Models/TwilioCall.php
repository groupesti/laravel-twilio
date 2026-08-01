<?php

declare(strict_types=1);

namespace Twilio\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Twilio\Concerns\HasUuid;
use Twilio\Database\Factories\TwilioCallFactory;

/**
 * Appels vocaux Twilio entrants et sortants.
 *
 * @method static count()
 * @method static latest()
 */
class TwilioCall extends Model
{
    use HasFactory;
    use HasUuid;
    use SoftDeletes;

    protected static function newFactory(): TwilioCallFactory
    {
        return TwilioCallFactory::new();
    }

    protected $fillable = [
        'twilio_sid',
        'direction',
        'from',
        'to',
        'status',
        'locale',
        'voice_mode',
        'agent_phone',
        'conference_name',
        'message',
        'answered_by',
        'duration',
        'price',
        'price_unit',
        'recording_url',
        'raw_payload',
        'started_at',
        'ended_at',
    ];

    protected function casts(): array
    {
        return [
            'duration' => 'integer',
            'price' => 'decimal:4',
            'raw_payload' => 'json',
            'started_at' => 'datetime',
            'ended_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }
}
