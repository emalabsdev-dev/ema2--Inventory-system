<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class DatabaseBackupCommand extends Command
{
    protected $signature = 'backup:database
                            {--disk= : Filesystem disk to store the backup}
                            {--compress : Compress the backup with gzip}';

    protected $description = 'Backup the database';

    public function handle(): int
    {
        $diskOption = $this->option('disk');
        $configuredDisk = config('backup.disk', 'local');
        $disk = is_string($diskOption) ? $diskOption : (is_string($configuredDisk) ? $configuredDisk : 'local');
        $compressOption = $this->option('compress');
        $compress = $compressOption !== false && $compressOption !== null ? true : (bool) config('backup.compress', true);
        $filename = 'backup-'.now()->format('Y-m-d-H-i-s').'.sql';

        $dbName = $this->getConfigString('database.connections.pgsql.database', 'inventario');
        $dbUser = $this->getConfigString('database.connections.pgsql.username', 'postgres');
        $dbPassword = $this->getConfigString('database.connections.pgsql.password', '');
        $dbHost = $this->getConfigString('database.connections.pgsql.host', '127.0.0.1');
        $dbPort = $this->getConfigString('database.connections.pgsql.port', '5432');

        $backupPath = storage_path("app/{$disk}/backups/{$filename}");

        $dir = dirname($backupPath);
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $command = sprintf(
            'PGPASSWORD=%s pg_dump -h %s -p %s -U %s -d %s -F c -f %s',
            escapeshellarg($dbPassword),
            escapeshellarg($dbHost),
            escapeshellarg($dbPort),
            escapeshellarg($dbUser),
            escapeshellarg($dbName),
            escapeshellarg($backupPath)
        );

        $this->info("Starting database backup to: {$filename}");

        $output = [];
        $returnVar = 0;
        exec($command, $output, $returnVar);

        if ($returnVar !== 0) {
            $this->error('Backup failed with exit code: '.$returnVar);

            return self::FAILURE;
        }

        $finalPath = $backupPath;
        if ($compress) {
            $compressedPath = $backupPath.'.gz';
            exec("gzip -f {$backupPath}", $gzOutput, $gzReturn);

            if ($gzReturn === 0) {
                $filename = $filename.'.gz';
                $finalPath = $compressedPath;
                $this->info('Backup compressed successfully.');
            }
        }

        $fileSize = filesize($finalPath);
        $size = is_int($fileSize) ? $fileSize : 0;
        $this->info("Backup completed: {$filename} (".$this->formatBytes($size).')');

        $this->cleanOldBackups($disk);

        return self::SUCCESS;
    }

    private function cleanOldBackups(string $disk): void
    {
        $keep = $this->getConfigInt('backup.keep_days', 30);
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

    private function getConfigString(string $key, string $default): string
    {
        $value = config($key);

        return is_string($value) ? $value : $default;
    }

    private function getConfigInt(string $key, int $default): int
    {
        $value = config($key);

        return is_int($value) ? $value : $default;
    }
}
