<?php

declare(strict_types=1);

namespace Awtechs\PublicUlid\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Symfony\Component\Uid\Ulid;

final class ValidUlid implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!is_string($value)) {
            $fail('The :attribute must be a valid ULID.');
            return;
        }

        try {
            Ulid::fromString($value);
        } catch (\Throwable) {
            $fail('The :attribute must be a valid ULID.');
        }
    }
}