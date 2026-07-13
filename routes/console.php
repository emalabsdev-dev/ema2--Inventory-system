<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('backup:database')->daily()->at('02:00')->withoutOverlapping();
Schedule::command('backup:storage')->weekly()->sundays()->at('03:00')->withoutOverlapping();

Schedule::command('model:prune')->daily();
Schedule::command('queue:prune-batches --hours=48')->daily();
Schedule::command('queue:prune-failed --hours=168')->daily();

Schedule::command('app:health-check')
    ->everyMinute()
    ->runInBackground()
    ->sendOutputTo(storage_path('logs/health-checks.log'));
