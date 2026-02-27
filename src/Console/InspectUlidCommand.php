<?php

declare(strict_types=1);

namespace Awtechs\PublicUlid\Console;

use Illuminate\Console\Command;
use Symfony\Component\Uid\Ulid;

final class InspectUlidCommand extends Command
{
    protected $signature = 'ulid:inspect {ulid}';
    protected $description = 'Decode ULID timestamp';

    public function handle(): int
    {
        $ulid = Ulid::fromString((string) $this->argument('ulid'));

        $this->line('');
        $this->line('<fg=cyan>ULID:</> ' . $ulid);
        $this->line('<fg=cyan>Date:</> ' . $ulid->getDateTime()->format('Y-m-d H:i:s.u'));
        $this->line('<fg=cyan>Binary:</> ' . bin2hex($ulid->toBinary()));
        $this->line('<fg=cyan>RFC4122:</> ' . $ulid->toRfc4122());

        return self::SUCCESS;
    }
}
