<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('orders:release-expired')->everyFiveMinutes()->withoutOverlapping();

Artisan::command('ops:heartbeat', function () {
    $path = storage_path('app/ops-cron-heartbeat.txt');
    if (! is_dir(dirname($path))) {
        mkdir(dirname($path), 0755, true);
    }

    file_put_contents($path, now()->toIso8601String());
    $this->info('Zapisano bicie serca harmonogramu Ops.');

    return 0;
})->purpose('Zapisuje znacznik czasu aktywności harmonogramu Cron dla endpointu /api/_webisko-health.');

Schedule::command('ops:heartbeat')->hourly()->withoutOverlapping();
