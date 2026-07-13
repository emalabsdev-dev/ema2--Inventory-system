<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class StorageBackupCommand extends Command
{
    protected $signature = 'backup:storage
                            {--disk= : Filesystem disk for the backup destination}';

    protected $description = 'Backup application storage files';

    public function handle(): int
    {
        $diskOption = $this->option('disk');
        $configuredDisk = config('backup.disk', 'local');
        $disk = is_string($diskOption) ? $diskOption : (is_string($configuredDisk) ? $configuredDisk : 'local');
        $filename = 'storage-backup-'.now()->format('Y-m-d-H-i-s').'.tar.gz';
        $backupDir = storage_path("app/{$disk}/backups");

        if (! is_dir($backupDir)) {
            mkdir($backupDir, 0755, true);
        }

        $backupPath = "{$backupDir}/{$filename}";
        $storagePath = storage_path();

        $this->info("Starting storage backup to: {$filename}");

        $command = sprintf(
            'tar -czf %s -C %s app/public framework/cache/data logs',
            escapeshellarg($backupPath),
            escapeshellarg($storagePath)
        );

        $output = [];
        $returnVar = 0;
        exec($command, $output, $returnVar);

        if ($returnVar !== 0) {
            $this->error('Storage backup failed with exit code: '.$returnVar);

            return self::FAILURE;
        }

        $fileSize = filesize($backupPath);
        $size = is_int($fileSize) ? $fileSize : 0;
        $this->info("Storage backup completed: {$filename} (".$this->formatBytes($size).')');

        $this->cleanOldBackups($disk);

        return self::SUCCESS;
    }

    private function cleanOldBackups(string $disk): void
    {
        $keepConfig = config('backup.keep_days');
        $keep = is_numeric($keepConfig) ? (int) $keepConfig : 30;
        $path = "{$disk}/backups";

        if (! Storage::disk('local')->exists($path)) {
            return;
        }

        $files = Storage::disk('local')->files($path);
        $cutoff = now()->subDays($keep);

        foreach ($files as $file) {
            if (! is_string($file)) {
                continue;
            }

            if (! str_contains($file, 'storage-backup-')) {
                continue;
            }

            $timestamp = Storage::disk('local')->lastModified($file);
            if (is_int($timestamp) && $timestamp < $cutoff->timestamp) {
                Storage::disk('local')->delete($file);
                $this->line(" Removed old backup: {$file}");
            }
        }
    }

    private function formatBytes(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $i = 0;

        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes = (int) ($bytes / 1024);
            $i++;
        }

        return (string) round($bytes, 2).' '.$units[$i];
    }
}
