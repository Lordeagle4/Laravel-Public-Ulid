<?php

declare(strict_types=1);

namespace Awtechs\PublicUlid\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Symfony\Component\Uid\Ulid;

final class BinaryUlidCast implements CastsAttributes
{
    public function get($model, string $key, $value, array $attributes): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        return Ulid::fromBinary($value)->toBase32();
    }

    public function set($model, string $key, $value, array $attributes): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        return $value instanceof Ulid
            ? $value->toBinary()
            : Ulid::fromString((string) $value)->toBinary();
    }
}
