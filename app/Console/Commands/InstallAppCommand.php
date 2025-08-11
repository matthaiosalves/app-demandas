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
            // 1) PRIMEIRO: Limpar todos os caches ANTES de qualquer coisa
            $this->info('🧹 Limpando caches primeiro...');
            $this->artisan('config:clear');
            $this->artisan('cache:clear');
            $this->artisan('route:clear');
            $this->artisan('view:clear');
            $this->artisan('optimize:clear');

            // 2) Aguardar para garantir que o cache foi totalmente limpo
            usleep(800000); // 0.8 segundos

            // 3) Garantir .env
            $this->prepareEnv();

            // 4) Gerar APP_KEY se não existir
            $this->generateAppKeyIfMissing();

            // 5) Verificar conexão atual após limpeza
            $this->displayCurrentDatabaseConfig();

            // 6) Criar DB se não existir (MySQL)
            $this->createDatabaseIfMissing();

            // 7) Evita erro de cache-table inexistente durante instalação
            $this->oldCacheStore = Config::get('cache.default');
            Config::set('cache.default', 'array');

            // 8) Migrações + seeds
            if ($this->option('fresh')) {
                $this->warn('⚠️  migrate:fresh (vai apagar dados).');
                $this->artisan('migrate:fresh', ['--force' => true]);
                $this->artisan('db:seed', ['--force' => true]);
            } else {
                $this->artisan('migrate', ['--force' => true]);
                $this->artisan('db:seed', ['--force' => true]);
            }

            // 9) Restaura cache default
            if ($this->oldCacheStore) {
                Config::set('cache.default', $this->oldCacheStore);
            }

            // 10) Finaliza limpando/otimizando
            $this->artisan('optimize:clear');

            $this->info('🚀 Instalação concluída!');
            return self::SUCCESS;
        } catch (Throwable $e) {
            $this->error('❌ Falha na instalação: ' . $e->getMessage());
            $this->line('Stack trace: ' . $e->getTraceAsString());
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

    protected function generateAppKeyIfMissing(): void
    {
        $appKey = Config::get('app.key');
        if (empty($appKey) || $appKey === 'base64:') {
            $this->artisan('key:generate', ['--force' => true]);
            $this->info('🔑 APP_KEY gerada.');
        } else {
            $this->comment('🔑 APP_KEY já existia (ok).');
        }
    }

    protected function displayCurrentDatabaseConfig(): void
    {
        $defaultConn = Config::get('database.default');
        $cfg = Config::get("database.connections.{$defaultConn}");

        $this->info("📊 Configuração atual do banco:");
        $this->line("   Conexão padrão: {$defaultConn}");
        $this->line("   Driver: " . ($cfg['driver'] ?? 'não definido'));

        if (isset($cfg['database'])) {
            $this->line("   Database: {$cfg['database']}");
        }
        if (isset($cfg['host'])) {
            $this->line("   Host: {$cfg['host']}:{$cfg['port']}");
        }
    }

    protected function createDatabaseIfMissing(): void
    {
        $defaultConn = Config::get('database.default');
        $cfg = Config::get("database.connections.{$defaultConn}");

        if (($cfg['driver'] ?? null) !== 'mysql') {
            $this->error("❌ Driver de DB não é mysql. Atual: " . ($cfg['driver'] ?? 'não definido'));
            $this->line("   Verifique seu arquivo .env e se o cache foi limpo corretamente.");
            throw new \Exception("Configuração de banco incorreta. Driver esperado: mysql, encontrado: " . ($cfg['driver'] ?? 'não definido'));
        }

        $dbName   = $cfg['database'] ?? null;
        $host     = $cfg['host'] ?? '127.0.0.1';
        $port     = $cfg['port'] ?? 3306;
        $user     = $cfg['username'] ?? null;
        $pass     = $cfg['password'] ?? '';
        $charset  = $cfg['charset'] ?? 'utf8mb4';
        $collate  = $cfg['collation'] ?? 'utf8mb4_unicode_ci';

        if (!$dbName || $user === null) {
            $this->error('❌ Config de MySQL incompleta no .env.');
            $this->line('   Verifique: DB_DATABASE, DB_USERNAME');
            throw new \Exception("Configuração de MySQL incompleta");
        }

        $this->info("🔍 Tentando conectar ao MySQL em {$host}:{$port} como {$user}");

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

            // Testa a conexão com o banco específico
            $testDsn = "mysql:host={$host};port={$port};dbname={$dbName}";
            $testPdo = new PDO($testDsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
            $this->info("✅ Conexão com o banco testada com sucesso");
        } catch (Throwable $e) {
            $this->error("❌ Erro ao conectar/criar banco: {$e->getMessage()}");
            $this->line("   Verifique se:");
            $this->line("   • MySQL está rodando na porta {$port}");
            $this->line("   • Usuário '{$user}' tem permissões corretas");
            $this->line("   • Senha está correta");
            throw $e;
        }
    }

    protected function artisan(string $cmd, array $params = [], ?string $okMsg = null, ?string $alreadyMsg = null): void
    {
        $this->comment("Executando: php artisan {$cmd}");

        $code = Artisan::call($cmd, $params);

        $out = trim(Artisan::output());
        if ($out !== '') {
            $this->line($out);
        }

        if ($okMsg && $code === 0) {
            $this->info($okMsg);
        }

        if ($code !== 0) {
            throw new \Exception("Comando 'php artisan {$cmd}' falhou com código {$code}");
        }
    }
}
