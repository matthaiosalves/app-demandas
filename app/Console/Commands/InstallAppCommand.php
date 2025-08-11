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
    protected $signature = 'app:install {--fresh : Refaz todas as migrações (apaga dados) e roda seeds} {--force-restart : Força reinicialização do processo}';
    protected $description = 'Instalação automática: .env, APP_KEY, criação do banco MySQL, migrations e seeders';

    protected ?string $oldCacheStore = null;

    public function handle(): int
    {
        $this->info('🔧 Iniciando instalação...');

        try {
            // Verificar se precisa limpar cache e tentar novamente
            if (!$this->option('force-restart') && $this->hasConfigurationIssues()) {
                return $this->retryWithCleanCache();
            }

            // 1) Garantir .env
            $this->prepareEnv();

            // 2) Gerar APP_KEY
            $this->artisan('key:generate', ['--force' => true], '🔑 APP_KEY gerada.', 'APP_KEY já existia (ok).');

            // 3) Debug das configurações atuais
            $this->debugCurrentConfig();

            // 4) Criar DB se não existir (MySQL)
            $this->createDatabaseIfMissing();

            // 5) Evita erro de cache-table inexistente durante instalação
            $this->oldCacheStore = Config::get('cache.default');
            Config::set('cache.default', 'array');

            // 6) Limpar config antes das migrações
            $this->artisan('config:clear');

            // 7) Migrações + seeds
            if ($this->option('fresh')) {
                $this->warn('⚠️  migrate:fresh (vai apagar dados).');
                $this->artisan('migrate:fresh', ['--force' => true]);
                $this->artisan('db:seed', ['--force' => true]);
            } else {
                $this->artisan('migrate', ['--force' => true]);
                $this->artisan('db:seed', ['--force' => true]);
            }

            // 8) Restaura cache default
            if ($this->oldCacheStore) {
                Config::set('cache.default', $this->oldCacheStore);
            }

            // 9) Finaliza limpando/otimizando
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

    protected function hasConfigurationIssues(): bool
    {
        $defaultConn = Config::get('database.default');
        $cfg = Config::get("database.connections.{$defaultConn}");

        // Se não for mysql, definitivamente tem problema
        if (($cfg['driver'] ?? null) !== 'mysql') {
            $this->line("🔍 Detectado driver não-MySQL: " . ($cfg['driver'] ?? 'null'));
            return true;
        }

        // Verificar se host/porta estão corretos comparando com .env
        $envHost = env('DB_HOST', '127.0.0.1');
        $envPort = env('DB_PORT', 3306);
        $configHost = $cfg['host'] ?? '127.0.0.1';
        $configPort = $cfg['port'] ?? 3306;

        if ($configHost !== $envHost || $configPort != $envPort) {
            $this->line("🔍 Detectado config MySQL diferente do .env:");
            $this->line("   .env: {$envHost}:{$envPort} vs Config: {$configHost}:{$configPort}");
            return true;
        }

        return false;
    }

    protected function retryWithCleanCache(): int
    {
        $this->warn('⚠️  Detectado problema de configuração. Limpando cache e tentando novamente...');

        // Limpar cache agressivamente
        $this->artisan('optimize:clear');

        // Aguardar
        usleep(500000); // 0.5 segundos

        // Chamar novamente com flag para evitar loop infinito
        $freshFlag = $this->option('fresh') ? '--fresh' : '';
        $exitCode = Artisan::call('app:install', [
            '--force-restart' => true,
            '--fresh' => $this->option('fresh')
        ]);

        // Mostrar output do comando
        $output = Artisan::output();
        if (trim($output)) {
            $this->line($output);
        }

        return $exitCode;
    }

    protected function debugCurrentConfig(): void
    {
        $defaultConn = Config::get('database.default');
        $cfg = Config::get("database.connections.{$defaultConn}");

        $this->info("🔍 Debug - Configuração atual:");
        $this->line("   Conexão: {$defaultConn}");
        $this->line("   Driver: " . ($cfg['driver'] ?? 'null'));
        $this->line("   Host: " . ($cfg['host'] ?? 'null') . ":" . ($cfg['port'] ?? 'null'));
        $this->line("   Database: " . ($cfg['database'] ?? 'null'));
        $this->line("   Username: " . ($cfg['username'] ?? 'null'));

        // Comparar com .env
        $this->line("🔍 Debug - Valores do .env:");
        $this->line("   DB_HOST: " . env('DB_HOST', 'null'));
        $this->line("   DB_PORT: " . env('DB_PORT', 'null'));
        $this->line("   DB_DATABASE: " . env('DB_DATABASE', 'null'));
        $this->line("   DB_USERNAME: " . env('DB_USERNAME', 'null'));
    }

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

        $this->info("🔗 Tentando conectar MySQL: {$user}@{$host}:{$port}");

        try {
            $dsn = "mysql:host={$host};port={$port}";
            $pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_TIMEOUT => 10
            ]);
            $pdo->exec(sprintf(
                "CREATE DATABASE IF NOT EXISTS `%s` CHARACTER SET %s COLLATE %s",
                str_replace('`', '``', $dbName),
                $charset,
                $collate
            ));
            $this->info("✅ Banco garantido: {$dbName}");
        } catch (Throwable $e) {
            $this->error("❌ Erro MySQL: {$e->getMessage()}");
            $this->line("   Host: {$host}:{$port}");
            $this->line("   User: {$user}");
            $this->line("   → Verifique se MySQL está rodando na porta {$port}");
            $this->line("   → Verifique se o usuário '{$user}' tem permissões");
            throw $e;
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
