<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('reminders:send')->everyFiveMinutes();
Schedule::command('queue:reset-daily')->dailyAt('00:05');
Schedule::command('slots:generate --days=7')->dailyAt('01:00');