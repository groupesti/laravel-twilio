<?php

declare(strict_types=1);

namespace Twilio\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Lang;
use Twilio\Database\Factories\TwilioStatusFactory;

/**
 * Statuts Twilio (table de référence).
 *
 * Étend ReferenceModel qui gère UUID v7, SoftDeletes, fillable standard et cache.
 * Champs supplémentaires : type, label_key, is_terminal.
 *
 * @method static count()
 * @method static firstOrCreate(array $array, array $array1)
 */
class TwilioStatus extends ReferenceModel
{
    use HasFactory;

    /** @var list<string> */
    protected $fillable = [
        'code',
        'label_fr',
        'label_en',
        'label_es',
        'description',
        'color',
        'icon',
        'sort_order',
        'is_active',
        'is_system',
        'type',
        'label_key',
        'is_terminal',
    ];

    protected $table = 'twilio_statuses';

    protected static function newFactory(): TwilioStatusFactory
    {
        return TwilioStatusFactory::new();
    }

    protected function casts(): array
    {
        return array_merge(parent::casts(), [
            'is_active' => 'boolean',
            'is_system' => 'boolean',
            'is_terminal' => 'boolean',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ]);
    }

    /**
     * Retourne le libellé traduit via label_key si disponible, sinon le code.
     */
    public function label(?string $locale = null): string
    {
        if ($this->label_key && Lang::has($this->label_key)) {
            return __($this->label_key);
        }

        return parent::label($locale);
    }
}
