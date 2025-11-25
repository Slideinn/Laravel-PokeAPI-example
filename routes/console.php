<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Schedule daily cache clearing at 12:00 UTC+1 (11:00 UTC)
Schedule::command('pokemon:cache:clear')
    ->dailyAt('11:00')
    ->timezone('UTC')
    ->description('Clear Pokemon cache daily at 12:00 UTC+1');
