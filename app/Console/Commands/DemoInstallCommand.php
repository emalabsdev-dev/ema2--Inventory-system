<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class DemoInstallCommand extends Command
{
    protected $signature = 'demo:install {--force : Ejecutar sin confirmaciones en entornos protegidos}';

    protected $description = 'Instala InventoryPro con datos demo, permisos, Swagger y caches listos para presentacion';

    public function handle(): int
    {
        if (app()->environment('production') && $this->option('force') !== true) {
            $this->error('demo:install es destructivo. Usa --force si realmente deseas ejecutarlo en production.');

            return self::FAILURE;
        }

        $this->runArtisanStep('app:cache:clear-all', 'Limpiando caches');
        $this->runArtisanStep('migrate:fresh', 'Ejecutando migraciones', ['--seed' => true, '--force' => true]);
        $this->runArtisanStep('db:seed', 'Generando datos demo', ['--class' => 'Database\\Seeders\\DemoDataSeeder', '--force' => true]);
        $this->runArtisanStep('permission:cache-reset', 'Regenerando permisos');
        $this->runArtisanStep('l5-swagger:generate', 'Regenerando Swagger');
        $this->runArtisanStep('app:optimize', 'Optimizando caches');

        $this->newLine();
        $this->info('Resumen demo:');
        $this->line('✔ Base de datos creada');
        $this->line('✔ Seeders ejecutados');
        $this->line('✔ Datos demo creados');
        $this->line('✔ Swagger generado');
        $this->line('✔ Proyecto listo');

        return self::SUCCESS;
    }

    /** @param array<string, mixed> $parameters */
    private function runArtisanStep(string $command, string $label, array $parameters = []): void
    {
        $this->line("{$label}...");
        Artisan::call($command, $parameters);
        $this->output->write(Artisan::output());
    }
}
