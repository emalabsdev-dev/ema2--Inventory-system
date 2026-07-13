<?php

return [
    'disk' => env('BACKUP_DISK', 'local'),
    'compress' => env('BACKUP_COMPRESS', true),
    'keep_days' => (int) env('BACKUP_KEEP_DAYS', 30),
];
