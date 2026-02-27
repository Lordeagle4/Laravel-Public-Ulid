# Laravel Public ULID

Binary ULID public identifiers for Laravel models.

This package stores ULIDs in a compact 16-byte binary column, casts them to
their canonical Base32 string form, and makes them suitable for public routes.

## Requirements

- PHP 8.2+
- Laravel 12+
- `symfony/uid` 7+

## Installation

```bash
composer require awtechs/laravel-public-ulid
```

## Quick Start

1. Add the schema macro in a migration:

```php
Schema::table('users', function (Blueprint $table) {
    $table->publicUlid();
});
```

2. Add the trait to your model:

```php
use Awtechs\PublicUlid\Concerns\HasPublicUlid;

final class User extends Model
{
    use HasPublicUlid;
}
```

Now `public_id` is automatically created as a ULID, stored as binary, and used
for route model binding.

## How It Works

- **Binary storage:** `public_id` is a 16-byte binary column.
- **Cast:** `public_id` is cast to a Base32 ULID string via `BinaryUlidCast`.
- **Auto-generation:** on `creating`, if `public_id` is missing, a ULID is set.
- **Route key:** `getRouteKeyName()` returns `public_id`.

## Casting

If you need to customize or reuse the cast directly:

```php
use Awtechs\PublicUlid\Casts\BinaryUlidCast;

protected $casts = [
    'public_id' => BinaryUlidCast::class,
];
```

## Validation Rule

```php
use Awtechs\PublicUlid\Rules\ValidUlid;

request()->validate([
    'public_id' => ['required', new ValidUlid()],
]);
```

## Console Command

Decode ULID details from the CLI:

```bash
php artisan ulid:inspect 01HZX9J4P7VWH2T0R0X6Q8N5E3
```

## Testing Helpers

```php
use Awtechs\PublicUlid\Testing\AssertsUlids;
use Awtechs\PublicUlid\Testing\GeneratesUlids;

final class ExampleTest extends TestCase
{
    use AssertsUlids;
    use GeneratesUlids;

    public function test_ulid_helpers(): void
    {
        $ulid = $this->newUlid();
        $this->assertValidUlid($ulid);
    }
}
```

Add the Faker provider if you need ULIDs in factories:

```php
use Awtechs\PublicUlid\Testing\Faker\PublicUlidProvider;

$faker->addProvider(new PublicUlidProvider($faker));
$faker->ulid();
```

## Notes

- The column name is `public_id` by design.
- ULIDs are stored in binary, but are exposed as Base32 strings in PHP.

## License

MIT
