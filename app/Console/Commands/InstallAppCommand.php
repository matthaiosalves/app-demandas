<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\File;
use PDO;
use Throwable;

class InstallAppCommand extends Command
{
    protected $signature = 'app:install {--fresh : Refaz todas as migrações (apaga dados) e roda seeds}';
    protected $description = 'Instalação automática: .env, APP_KEY, criação do banco MySQL, migrations e seeders';

    protected ?string $oldCacheStore = null;

    public function handle(): int
    {
        $this->info('🔧 Iniciando instalação...');

        try {
            // 1) Garantir .env
            $this->prepareEnv();

            // 2) Gerar APP_KEY
            $this->artisan('key:generate', ['--force' => true], '🔑 APP_KEY gerada.', 'APP_KEY já existia (ok).');

            // 3) Criar DB se não existir (MySQL)
            $this->createDatabaseIfMissing();

            // 4) Evita erro de cache-table inexistente durante instalação
            $this->oldCacheStore = Config::get('cache.default');
            Config::set('cache.default', 'array');

            // 5) Limpar config antes das migrações
            $this->artisan('config:clear');

            // 6) Migrações + seeds
            if ($this->option('fresh')) {
                $this->warn('⚠️  migrate:fresh (vai apagar dados).');
                $this->artisan('migrate:fresh', ['--force' => true]);
                $this->artisan('db:seed', ['--force' => true]);
            } else {
                $this->artisan('migrate', ['--force' => true]);
                $this->artisan('db:seed', ['--force' => true]);
            }

            // 7) Restaura cache default
            if ($this->oldCacheStore) {
                Config::set('cache.default', $this->oldCacheStore);
            }

            // 8) Finaliza limpando/otimizando
            $this->artisan('optimize:clear');
            $this->artisan('route:clear');

            $this->info('🚀 Instalação concluída!');
            return self::SUCCESS;
        } catch (Throwable $e) {
            $this->error('❌ Falha na instalação: ' . $e->getMessage());
            return self::FAILURE;
        }
    }

    // -------- helpers --------

    protected function prepareEnv(): void
    {
        $envPath = base_path('.env');
        if (!File::exists($envPath)) {
            if (File::exists(base_path('.env.example'))) {
                File::copy(base_path('.env.example'), $envPath);
                $this->info('📄 .env criado a partir do .env.example');
            } else {
                $this->warn('⚠️  .env.example não encontrado — crie seu .env manualmente.');
            }
        } else {
            $this->comment('📄 .env já existe (ok).');
        }
    }

    protected function createDatabaseIfMissing(): void
    {
        $defaultConn = Config::get('database.default');
        $cfg = Config::get("database.connections.{$defaultConn}");

        if (($cfg['driver'] ?? null) !== 'mysql') {
            $this->comment("ℹ️  Driver de DB não é mysql ({$defaultConn}). Pulando criação.");
            return;
        }

        $dbName   = $cfg['database'] ?? null;
        $host     = $cfg['host'] ?? '127.0.0.1';
        $port     = $cfg['port'] ?? 3306;
        $user     = $cfg['username'] ?? null;
        $pass     = $cfg['password'] ?? '';
        $charset  = $cfg['charset'] ?? 'utf8mb4';
        $collate  = $cfg['collation'] ?? 'utf8mb4_unicode_ci';

        if (!$dbName || $user === null) {
            $this->warn('⚠️  Config de MySQL incompleta no .env (DB_DATABASE/DB_USERNAME).');
            return;
        }

        try {
            $dsn = "mysql:host={$host};port={$port}";
            $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
            $pdo->exec(sprintf(
                "CREATE DATABASE IF NOT EXISTS `%s` CHARACTER SET %s COLLATE %s",
                str_replace('`', '``', $dbName),
                $charset,
                $collate
            ));
            $this->info("✅ Banco garantido: {$dbName}");
        } catch (Throwable $e) {
            $this->warn("⚠️  Não consegui criar/verificar o banco automaticamente: {$e->getMessage()}");
            $this->line("    → Crie manualmente o DB `{$dbName}` e rode novamente.");
        }
    }

    protected function artisan(string $cmd, array $params = [], ?string $okMsg = null, ?string $alreadyMsg = null): void
    {
        $code = Artisan::call($cmd, $params);
        // Mensagem padrão/extra
        if ($okMsg) $this->info($okMsg);
        $out = trim(Artisan::output());
        if ($out !== '') $this->line($out);
    }
}
