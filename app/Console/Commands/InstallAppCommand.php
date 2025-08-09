<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use PDO;

class InstallAppCommand extends Command
{
    protected $signature = 'app:install {--fresh : Refaz todas as migrações (apaga dados) e roda seeds}';
    protected $description = 'Instalação automática: .env, APP_KEY, criação do banco MySQL, migrations e seeders';

    public function handle(): int
    {
        $this->info('🔧 Iniciando instalação...');

        // 1) Garantir .env
        $envPath = base_path('.env');
        if (!file_exists($envPath)) {
            if (file_exists(base_path('.env.example'))) {
                copy(base_path('.env.example'), $envPath);
                $this->info('📄 .env criado a partir do .env.example');
            } else {
                $this->warn('⚠️  .env.example não encontrado — crie seu .env manualmente.');
            }
        } else {
            $this->comment('📄 .env já existe (ok).');
        }

        // 2) Gerar APP_KEY
        Artisan::call('key:generate', ['--force' => true]);
        $this->info('🔑 APP_KEY gerada.');

        // 3) Criar DB se não existir (MySQL)
        $defaultConn = Config::get('database.default');
        if ($defaultConn === 'mysql') {
            $cfg = Config::get('database.connections.mysql');
            $dbName = $cfg['database'] ?? null;
            $host   = $cfg['host'] ?? '127.0.0.1';
            $port   = $cfg['port'] ?? 3306;
            $user   = $cfg['username'] ?? null;
            $pass   = $cfg['password'] ?? '';

            if ($dbName && $user !== null) {
                try {
                    $dsn = "mysql:host={$host};port={$port}";
                    $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
                    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                    $this->info("✅ Banco garantido: {$dbName}");
                } catch (\Throwable $e) {
                    $this->warn("⚠️  Não consegui criar/verificar o banco automaticamente: {$e->getMessage()}");
                    $this->line("    -> Crie manualmente o DB `{$dbName}` e rode novamente.");
                }
            } else {
                $this->warn('⚠️  Config de MySQL incompleta no .env (DB_DATABASE/DB_USERNAME/DB_PASSWORD).');
            }
        } else {
            $this->comment("ℹ️  Driver de DB padrão não é mysql ({$defaultConn}). Pulando criação de banco.");
        }

        // 4) Migrations (+ opcional fresh)
        if ($this->option('fresh')) {
            $this->warn('⚠️  migrate:fresh (vai apagar dados).');
            Artisan::call('migrate:fresh', ['--force' => true]);
        } else {
            Artisan::call('migrate', ['--force' => true]);
        }
        $this->line(Artisan::output());

        // 5) Seeds
        Artisan::call('db:seed', ['--force' => true]);
        $this->line(Artisan::output());
        $this->info('🌱 Seeds executadas.');

        // 6) Limpa/atualiza caches básicos
        Artisan::call('route:clear');
        Artisan::call('config:clear');

        $this->info('🚀 Instalação concluída!');
        return self::SUCCESS;
    }
}
