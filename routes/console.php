<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('articles:publish-scheduled')->everyMinute()->withoutOverlapping();

/*
 * Newsletter emails are queued. Working the queue from the scheduler means the single
 * `schedule:run` cron entry also delivers them; a separate queue cron is optional.
 */
Schedule::command('queue:work --stop-when-empty --tries=3 --max-time=50')->everyMinute()->withoutOverlapping();

/*
 * Daily backup of the database and uploads, in East Africa Time. Old archives are removed
 * first to free disk space, and the last check emails an alert if no recent backup exists.
 */
Schedule::command('backup:clean')->dailyAt('01:30')->timezone(config('app.publishing_timezone'))->withoutOverlapping();
Schedule::command('backup:run')->dailyAt('02:00')->timezone(config('app.publishing_timezone'))->withoutOverlapping();
Schedule::command('backup:monitor')->dailyAt('08:00')->timezone(config('app.publishing_timezone'))->withoutOverlapping();
