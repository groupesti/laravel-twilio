<?php

declare(strict_types=1);

namespace Twilio\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Twilio\Concerns\HasUuid;
use Twilio\Database\Factories\TwilioTotpFactory;

/**
 * Codes TOTP (one-time password) envoyés via Twilio pour l'authentification.
 *
 * Pas de SoftDeletes : les codes expirés sont nettoyés périodiquement par un job.
 */
class TwilioTotp extends Model
{
    use HasFactory;
    use HasUuid;
    use SoftDeletes;

    /** @var list<string> */
    protected $fillable = [
        'twilio_config_id',
        'phone',
        'code_hash',
        'length',
        'channel',
        'status',
        'expires_at',
        'sent_at',
        'verified_at',
        'metadata',
    ];

    protected static function newFactory(): TwilioTotpFactory
    {
        return TwilioTotpFactory::new();
    }

    protected function casts(): array
    {
        return [
            'length' => 'integer',
            'metadata' => 'json',
            'expires_at' => 'datetime',
            'sent_at' => 'datetime',
            'verified_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function config(): BelongsTo
    {
        return $this->belongsTo(TwilioConfig::class, 'twilio_config_id');
    }
}
