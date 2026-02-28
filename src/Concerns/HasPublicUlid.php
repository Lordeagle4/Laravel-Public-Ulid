<?php

declare(strict_types=1);

namespace Awtechs\PublicUlid\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Awtechs\PublicUlid\Casts\BinaryUlidCast;
use Symfony\Component\Uid\Ulid;

trait HasPublicUlid
{
    final public function initializeHasPublicUlid(): void
    {
        $this->casts['public_id'] = BinaryUlidCast::class;
    }

    final protected static function bootHasPublicUlid(): void
    {
        static::creating(static function (Model $model): void {
            $attributes = $model->getAttributes();

            if (!array_key_exists('public_id', $attributes) || $attributes['public_id'] === null || $attributes['public_id'] === '') {
                $model->setAttribute('public_id', (string) Str::ulid());
            }
        });
    }

    final public function getRouteKeyName(): string
    {
        return 'public_id';
    }

    public function resolveRouteBindingQuery($query, $value, $field = null): Builder
    {
        $field ??= $this->getRouteKeyName();

        if ($field === 'public_id' && is_string($value) && $value !== '') {
            $value = Ulid::fromString($value)->toBinary();
        }

        return $query->where($field, $value);
    }
}
