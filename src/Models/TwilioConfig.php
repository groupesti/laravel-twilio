<?php

declare(strict_types=1);

namespace Twilio\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Twilio\Concerns\HasUuid;
use Twilio\Database\Factories\TwilioConfigFactory;

/**
 * Configuration structurée du module Twilio.
 *
 * Modèle de configuration par instance (account_sid, tokens, options).
 * Distinct de ModuleConfig (key-value) car chaque ligne est une config complète.
 */
class TwilioConfig extends Model
{
    use HasFactory;
    use HasUuid;
    use SoftDeletes;

    /** @var list<string> */
    protected $fillable = [
        'name',
        'account_sid',
        'auth_token',
        'from_number',
        'messaging_service_sid',
        'webhook_base_url',
        'validate_signature',
        'default_voice_locale',
        'default_voice_message',
        'inbound_voice_message',
        'enable_recording',
        'recording_mode',
        'enable_conference',
        'default_agent_phone',
        'totp_length',
        'totp_expires_in_minutes',
        'is_active',
        'metadata',
    ];

    /** @var list<string> */
    protected $hidden = [
        'metadata',
    ];

    protected static function newFactory(): TwilioConfigFactory
    {
        return TwilioConfigFactory::new();
    }

    protected function casts(): array
    {
        return [
            'auth_token' => 'encrypted',
            'validate_signature' => 'boolean',
            'enable_recording' => 'boolean',
            'enable_conference' => 'boolean',
            'totp_length' => 'integer',
            'totp_expires_in_minutes' => 'integer',
            'is_active' => 'boolean',
            'metadata' => 'json',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    /**
     * Retourne la configuration active la plus récente.
     */
    public static function active(): ?self
    {
        return self::query()
            ->where('is_active', true)
            ->latest('id')
            ->first();
    }
}
