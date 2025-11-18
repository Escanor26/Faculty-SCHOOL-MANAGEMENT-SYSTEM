<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected $commands = [
        Commands\DeleteExpiredAnnouncements::class,
    ];

    protected function schedule(Schedule $schedule)
    {
        $schedule->command('announcements:delete-expired')->daily();
    }

    protected function commands()
    {
        $this->load(__DIR__.'/Commands');
    }
}
