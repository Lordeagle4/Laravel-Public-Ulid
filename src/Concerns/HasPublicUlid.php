<?php

declare(strict_types=1);

namespace Awtechs\PublicUlid\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Awtechs\PublicUlid\Casts\BinaryUlidCast;

trait HasPublicUlid
{
    final public function initializeHasPublicUlid(): void
    {
        $this->casts['public_id'] = BinaryUlidCast::class;
    }

    final protected static function bootHasPublicUlid(): void
    {
        static::creating(static function (Model $model): void {
            if (!$model->getAttribute('public_id')) {
                $model->setAttribute('public_id', Str::ulid());
            }
        });
    }

    final public function getRouteKeyName(): string
    {
        return 'public_id';
    }
}