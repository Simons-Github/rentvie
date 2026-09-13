<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('follow-ups:send')
    ->dailyAt('08:00')
    ->timezone('Europe/Vienna')
    ->withoutOverlapping();

Schedule::command('horizon:snapshot')
    ->everyFiveMinutes()
    ->withoutOverlapping();
