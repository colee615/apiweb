<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Console\Commands\SyncBisaExchangeRate;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->command('postalshopper:sync-bisa-rate')
            ->hourly()
            ->timezone('America/La_Paz')
            ->withoutOverlapping(10);
    }

    /**
     * Registrar comandos personalizados.
     */
    protected $commands = [
        \App\Console\Commands\CleanupCmsAssets::class,
        SyncBisaExchangeRate::class,
    ];
}
