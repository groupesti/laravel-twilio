<?php

declare(strict_types=1);

namespace Twilio\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Twilio\Concerns\HasUuid;
use Twilio\Database\Factories\TwilioAuditFactory;

/**
 * Append-only audit log for all Twilio events (webhooks, API calls, errors).
 */
class TwilioAudit extends Model
{
    use HasFactory;
    use HasUuid;
    use SoftDeletes;

    /** @var list<string> */
    protected $fillable = [
        'event',
        'level',
        'source',
        'auditable_type',
        'auditable_id',
        'twilio_sid',
        'status',
        'request_method',
        'request_path',
        'ip_address',
        'payload',
        'response',
        'exception_class',
        'exception_message',
    ];

    protected static function newFactory(): TwilioAuditFactory
    {
        return TwilioAuditFactory::new();
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'auditable_id' => 'string',
            'payload' => 'json',
            'response' => 'json',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }
}
