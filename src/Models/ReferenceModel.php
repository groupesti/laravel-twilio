<?php

declare(strict_types=1);

namespace Twilio\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Twilio\Concerns\HasUuid;

/**
 * Modèle de base des tables de référence du package.
 *
 * Fournit la clé primaire UUID, le soft delete, les colonnes standard
 * (code, libellés multilingues, couleur, icône, ordre) et la résolution
 * du libellé selon la locale courante.
 *
 * Remplace la dépendance applicative App\Support\Models\ReferenceModel.
 */
abstract class ReferenceModel extends Model
{
    use HasUuid;
    use SoftDeletes;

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
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
            'is_system' => 'boolean',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    /**
     * Libellé dans la locale demandée, avec repli sur fr, en puis le code.
     */
    public function label(?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();

        foreach ([$locale, substr($locale, 0, 2), 'fr', 'en'] as $candidate) {
            $value = $this->getAttribute('label_'.$candidate);

            if (is_string($value) && $value !== '') {
                return $value;
            }
        }

        return (string) $this->getAttribute('code');
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('code');
    }
}
