<?php

declare(strict_types=1);

namespace Awtechs\PublicUlid\Testing;

use Symfony\Component\Uid\Ulid;

trait GeneratesUlids
{
    final protected function newUlid(): string
    {
        return (string) new Ulid();
    }
}