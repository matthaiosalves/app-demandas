<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use PDO;

class AppInstall extends Command
{
    protected $signature = 'app:install {--fresh : Dropa e recria as tabelas}';
    protected $description = 'Cria o banco (se possível), roda migrations e seed.';

    public function handle(): int
    {
        $this->info('→ Verificando banco de dados…');

        $driver = Config::get('database.default'); // mysql
        $cfg    = Config::get("database.connections.$driver");

        // Tenta criar o DB se não existir (MySQL)
        if ($driver === 'mysql' && !empty($cfg['database'])) {
            try {
                $dsn  = "mysql:host={$cfg['host']};port={$cfg['port']}";
                $pdo  = new PDO($dsn, $cfg['username'], $cfg['password'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
                $db   = $cfg['database'];
                $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                $this->info("✓ Banco garantido: {$db}");
            } catch (\Throwable $e) {
                $this->warn('! Não consegui criar o DB automaticamente (sem permissão?). Prosseguindo…');
            }
        }

        // Migrações
        if ($this->option('fresh')) {
            Artisan::call('migrate:fresh', ['--force' => true]);
            $this->info('✓ migrate:fresh ok');
        } else {
            Artisan::call('migrate', ['--force' => true]);
            $this->info('✓ migrate ok');
        }

        // Seed
        Artisan::call('db:seed', ['--force' => true]);
        $this->info('✓ seed ok');

        // caches
        Artisan::call('config:cache');
        Artisan::call('route:clear');

        $this->info('✔ Instalação concluída.');
        return self::SUCCESS;
    }
}
