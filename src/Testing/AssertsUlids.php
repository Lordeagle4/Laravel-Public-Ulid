<?php

declare(strict_types=1);

namespace Awtechs\PublicUlid\Testing;

use PHPUnit\Framework\Assert;
use Symfony\Component\Uid\Ulid;

trait AssertsUlids
{
    final public function assertValidUlid(string $value): void
    {
        try {
            Ulid::fromString($value);
        } catch (\Throwable) {
            Assert::fail("Failed asserting that [$value] is a valid ULID.");
        }

        Assert::assertTrue(true);
    }

    final public function assertUlidsEqual(string $expected, string $actual): void
    {
        Assert::assertSame(
            Ulid::fromString($expected)->toBase32(),
            Ulid::fromString($actual)->toBase32(),
            'ULIDs do not match.'
        );
    }

    final public function assertUlidChronological(string $earlier, string $later): void
    {
        Assert::assertTrue(
            strcmp($earlier, $later) < 0,
            'ULIDs are not in chronological order.'
        );
    }
}