<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Check for popular people every day at 9:00 AM
        $schedule->command('check:popular-people')
            ->dailyAt('09:00')
            ->emailOutputOnFailure(config('mail.admin_email', env('ADMIN_EMAIL')));
        
        // Every hour
        // $schedule->command('check:popular-people')->hourly();
        
        // Every 30 minutes
        // $schedule->command('check:popular-people')->everyThirtyMinutes();
        
        // Every day at midnight
        // $schedule->command('check:popular-people')->daily();
        
        // Every Monday at 8 AM
        // $schedule->command('check:popular-people')->weekly()->mondays()->at('08:00');
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}