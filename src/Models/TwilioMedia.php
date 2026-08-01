<?php

declare(strict_types=1);

namespace Twilio\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Twilio\Concerns\HasUuid;
use Twilio\Database\Factories\TwilioMediaFactory;

/**
 * Médias attachés à un message Twilio (images, fichiers, etc.).
 *
 * Pas de SoftDeletes : les médias sont liés au cycle de vie du message parent.
 *
 * @method static count()
 *
 * @property mixed $local_path
 * @property mixed $url
 * @property mixed $id
 * @property mixed $content_type
 */
class TwilioMedia extends Model
{
    use HasFactory;
    use HasUuid;
    use SoftDeletes;

    /** @var list<string> */
    protected $fillable = [
        'twilio_message_id',
        'twilio_message_sid',
        'media_sid',
        'url',
        'content_type',
        'disk',
        'local_path',
        'downloaded_at',
        'size',
        'raw_payload',
    ];

    protected $table = 'twilio_media';

    protected static function newFactory(): TwilioMediaFactory
    {
        return TwilioMediaFactory::new();
    }

    protected function casts(): array
    {
        return [
            'raw_payload' => 'json',
            'downloaded_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function message(): BelongsTo
    {
        return $this->belongsTo(TwilioMessage::class, 'twilio_message_id');
    }
}
