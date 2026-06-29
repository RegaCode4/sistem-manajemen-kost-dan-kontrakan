<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Generate monthly rent invoices on the 1st of each month.
Schedule::command('invoices:generate')->monthlyOn(1, '01:00');

// Send due-date reminders (H-3 / H+1) and apply late fees daily.
Schedule::command('invoices:remind')->dailyAt('08:00');
