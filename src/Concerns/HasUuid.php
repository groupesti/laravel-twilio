<?php

declare(strict_types=1);

namespace Twilio\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Clé primaire UUID (v7, ordonnée dans le temps) pour les modèles du package.
 *
 * Remplace la dépendance applicative App\Traits\HasUuid afin que le package
 * reste autonome.
 */
trait HasUuid
{
    protected static function bootHasUuid(): void
    {
        static::creating(function (Model $model): void {
            $key = $model->getKeyName();

            if (! $model->getAttribute($key)) {
                $model->setAttribute($key, static::newUuid());
            }
        });
    }

    public function getIncrementing(): bool
    {
        return false;
    }

    public function getKeyType(): string
    {
        return 'string';
    }

    /**
     * UUID v7 lorsque disponible, sinon UUID ordonné (v4 monotone).
     */
    protected static function newUuid(): string
    {
        return method_exists(Str::class, 'uuid7')
            ? (string) Str::uuid7()
            : (string) Str::orderedUuid();
    }
}
