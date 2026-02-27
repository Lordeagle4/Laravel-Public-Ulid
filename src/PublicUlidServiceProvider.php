<?php

declare(strict_types=1);

namespace Awtechs\PublicUlid;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\ServiceProvider;
use Awtechs\PublicUlid\Console\InspectUlidCommand;

final class PublicUlidServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->registerSchemaMacro();

        if ($this->app->runningInConsole()) {
            $this->commands([
                InspectUlidCommand::class,
            ]);
        }
    }

    private function registerSchemaMacro(): void
    {
        Blueprint::macro('publicUlid', function (): void {
            /** @var Blueprint $this */
            $this->binary('public_id', 16)->unique();
        });
    }
}