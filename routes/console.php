<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Send appointment reminders and check inventory daily at 9 AM
Schedule::command('notifications:send-scheduled')->dailyAt('09:00');

// Check inventory levels again at 2 PM
Schedule::command('notifications:send-scheduled')->dailyAt('14:00');
