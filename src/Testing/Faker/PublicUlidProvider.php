<?php

declare(strict_types=1);

namespace Awtechs\PublicUlid\Testing\Faker;

use Faker\Provider\Base;
use Symfony\Component\Uid\Ulid;

final class PublicUlidProvider extends Base
{
    public function ulid(): string
    {
        return (string) new Ulid();
    }
}