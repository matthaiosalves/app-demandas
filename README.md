# 📦 app-demandas

Sistema Laravel para gerenciamento de **categorias** e **demandas** com API REST, migrations automáticas e seeders.  
Conta com um comando de instalação que prepara todo o ambiente, incluindo criação do banco de dados, rodando migrations e populando dados iniciais.

---

## 📸 Capturas do Sistema

### Interface Principal
![Interface do Sistema](https://i.imgur.com/92kEWus.png)

### Modelo de Dados e Arquitetura
![Modelo de Banco, MVC e Regras](https://i.imgur.com/OQuUlhs.jpeg)

---

## 🚀 Tecnologias
- [PHP 8.2+](https://www.php.net/)
- [Laravel 12](https://laravel.com/)
- MySQL 8+ (ou compatível)
- Composer
- PHPUnit (para testes)
- FakerPHP (para gerar dados fake)
- Laravel Sail *(opcional)*

---

## 📂 Estrutura de Pastas Importantes
```
app/
 ├── Console/
 │    └── Commands/       # Comandos Artisan customizados
 │         └── InstallAppCommand.php
 │    └── Kernel.php
 ├── Http/
 │    ├── Controllers/    # Controladores da aplicação
 │    └── Requests/       # Validação de requests
 ├── Models/              # Modelos do Eloquent
 │    ├── Categoria.php
 │    ├── Demanda.php
 │    ├── Configuracao.php
 │    └── User.php
database/
 ├── factories/           # Fábricas para gerar dados fake
 ├── migrations/          # Estrutura do banco
 └── seeders/             # População inicial
resources/
 ├── views/               # Templates Blade
 └── js/                  # Scripts JavaScript
routes/
 ├── web.php              # Rotas web
 └── api.php              # Rotas da API
```

---

## ⚙️ Instalação

### 1️⃣ Clonar o repositório
```bash
git clone https://github.com/seu-usuario/app-demandas.git
cd app-demandas
```

### 2️⃣ Instalar dependências
```bash
composer install
```

### 3️⃣ Configurar o `.env`
Copie o arquivo de exemplo e ajuste as variáveis:
```bash
cp .env.example .env
```
Defina suas credenciais de banco MySQL:
```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=app_demandas
DB_USERNAME=root
DB_PASSWORD=
```

> 💡 **Dica:** Você pode alterar `DB_PORT` para outra porta (como `3307`), que o comando de instalação reconhecerá automaticamente.

### 4️⃣ Instalação Automática
Execute o comando customizado para setup completo:

```bash
php artisan app:install --fresh
```

### 5️⃣ Iniciar o servidor
Para ativar o servidor de desenvolvimento:

```bash
php artisan serve
```

O sistema estará disponível em: **http://localhost:8000** ou **http://127.0.0.1:8000**

> 🌐 **Servidor personalizado:** Para usar uma porta específica, execute:
> ```bash
> php artisan serve --port=8080
> ```

---

## 🛠️ O que o Comando de Instalação Faz

O comando `php artisan app:install --fresh` executa automaticamente:

1. ✅ Cria o arquivo `.env` a partir do `.env.example` (se não existir)
2. 🔑 Gera a `APP_KEY` automaticamente
3. 🗄️ Cria o banco de dados (se as permissões MySQL permitirem)
4. 📋 Executa as migrations (`migrate:fresh`)
5. 🌱 Executa os seeders para popular dados iniciais
6. 🧹 Limpa caches de configuração e rotas
7. ⚡ Otimiza a aplicação para desenvolvimento

---

## 🔍 Funcionalidades Principais

### 1. 💰 Controle de Limite Mensal
- Configuração flexível de limite de gastos mensal
- Cálculo automático da soma de todas as demandas do mês atual
- Exibição do percentual gasto em tempo real

### 2. 🚦 Sistema de Semáforos Inteligente
Indicador visual que mostra a proximidade do limite mensal:

- 🟢 **Verde** → Abaixo de 70% do limite (situação tranquila)
- 🟡 **Amarelo** → Entre 70% e 100% do limite (atenção necessária)
- 🔴 **Vermelho** → Ultrapassou o limite (alerta crítico)

> 📊 **Configurável:** É possível ajustar a porcentagem de infração que define quando o alerta começa.

### 3. ⚠️ Sistema de Alertas
- Aviso automático quando o valor total do mês ultrapassa o limite
- Notificações visuais claras e intuitivas
- Histórico de infrações por período

### 4. 🔍 Filtros Avançados e Paginação
- **Filtro por data:** Data específica ou período personalizado
- **Filtro por categoria:** Visualização segmentada dos gastos
- **Paginação inteligente:** Número de itens configurável via `per_page`
- **Busca:** Localização rápida de demandas específicas

### 5. 🔌 API REST Completa
Endpoints robustos para **categorias** e **demandas**, permitindo:
- Integração com sistemas externos
- Desenvolvimento de aplicativos mobile
- Automações e relatórios personalizados

---

## 🔌 Documentação da API

### **Categorias**
| Método  | Endpoint                      | Descrição                    | Parâmetros                |
|---------|-------------------------------|------------------------------|---------------------------|
| GET     | `/api/categorias`             | Lista todas as categorias    | `only_active=1` (opcional)|
| POST    | `/api/categorias`             | Criar nova categoria         | `name` (obrigatório)      |
| PUT     | `/api/categorias/{id}`        | Atualizar categoria          | `name` (obrigatório)      |
| DELETE  | `/api/categorias/{id}`        | Desativar categoria          | -                         |

### **Demandas**
| Método  | Endpoint                      | Descrição                    | Parâmetros                           |
|---------|-------------------------------|------------------------------|--------------------------------------|
| GET     | `/api/demandas`               | Lista demandas               | `start`, `end`, `category_id`, `per_page` |
| POST    | `/api/demandas`               | Criar nova demanda           | `name`, `amount`, `category_id`, `spent_at` |
| PUT     | `/api/demandas/{id}`          | Atualizar demanda            | `name`, `amount`, `category_id`, `spent_at` |
| DELETE  | `/api/demandas/{id}`          | Desativar demanda            | -                         |

#### Exemplo de Uso da API:
```bash
# Listar demandas do período
curl "http://localhost:8000/api/demandas?start=2025-08-01&end=2025-08-31"

# Criar nova demanda
curl -X POST http://localhost:8000/api/demandas \
  -H "Content-Type: application/json" \
  -d '{"name":"Café","amount":15.50,"category_id":1,"spent_at":"2025-08-10"}'
```

---

## 📊 Dados Iniciais (Seeders)

Após executar `php artisan app:install --fresh`, o sistema criará:

### Configurações Padrão
```json
{
  "limite_mensal": 1000.00,
  "porcentagem_infracao": 70,
  "moeda_padrao": "BRL"
}
```

### Categorias de Exemplo
```json
[
  { "id": 1, "name": "Alimentação", "is_active": true },
  { "id": 2, "name": "Transporte", "is_active": true },
  { "id": 3, "name": "Lazer", "is_active": true },
  { "id": 4, "name": "Saúde", "is_active": true },
  { "id": 5, "name": "Educação", "is_active": true }
]
```

### Demandas de Exemplo
```json
[
  { "name": "Almoço no restaurante", "amount": 35.90, "category_id": 1, "spent_at": "2025-08-01" },
  { "name": "Passagem de ônibus", "amount": 5.50, "category_id": 2, "spent_at": "2025-08-02" },
  { "name": "Cinema", "amount": 28.00, "category_id": 3, "spent_at": "2025-08-03" }
]
```

---

## 🧪 Testes Automatizados

O projeto inclui uma suíte completa de testes para garantir a qualidade do código:

### Executar todos os testes:
```bash
php artisan test
```

### Executar testes específicos:
```bash
# Testar apenas APIs
php artisan test --filter=ApiTest

# Testar com cobertura
php artisan test --coverage
```

### Tipos de teste incluídos:
- ✅ **Testes de API:** Validação de endpoints e responses
- ✅ **Testes de Models:** Validação de relacionamentos e regras
- ✅ **Testes de Controllers:** Lógica de negócio
- ✅ **Testes de Commands:** Comando de instalação

---

## 💡 Justificativa das Decisões Técnicas

### Escolha do Framework: Laravel

**Laravel vs. WordPress:**

Embora eu tenha experiência com **WordPress** e seria mais rápido inicialmente, optei pelo **Laravel** porque:

- ✅ **Arquitetura MVC (obrigatório):** Laravel implementa MVC nativamente, WordPress é mais adequado para CMS
- ✅ **API REST:** Laravel oferece ferramentas nativas para APIs (Resource Controllers, API Routes)  
- ✅ **Escalabilidade:** Preparado para crescimento do sistema e lógica de negócio complexa
- ✅ **Testes automatizados:** PHPUnit integrado facilita desenvolvimento confiável

### Principais Decisões Técnicas

**1. Estrutura de Dados:**
- **Soft Deletes:** `is_active` mantém histórico sem quebrar integridade referencial
- **Migrações:** Versionamento da estrutura do banco para deploys seguros

**2. Frontend Simples:**
- **JavaScript Vanilla:** Evita complexidade desnecessária para um MVP
- **Server-Side Rendering:** Melhor performance inicial sem frameworks JS pesados

**3. API RESTful:**
- **Resource Controllers:** Organização padronizada dos endpoints
- **Validation Requests:** Regras de validação separadas dos controllers

**4. Automação:**
- **Comando personalizado:** `php artisan app:install` automatiza setup completo
- **Seeders:** População de dados inicial para desenvolvimento e testes

### Benefícios das Escolhas

**Produtividade:** Setup em 5 minutos, CRUD automático via Eloquent, debug integrado  
**Manutenibilidade:** Código organizado, separação de responsabilidades  
**Segurança:** Proteção CSRF nativa, validação centralizada, prevenção SQL Injection  
**Futuro:** Preparado para filas, cache, containerização e CI/CD  

### Compromissos Assumidos

**Simplicidade vs. Funcionalidade:** Priorizei features essenciais bem implementadas sobre complexidade desnecessária  
**MVP vs. Over-engineering:** Foco em entregar funcional rapidamente com arquitetura sólida para evolução

---

## 🔧 Ambientes Recomendados

### Opções de Servidor Local:
- 🚀 **[Laragon](https://laragon.org/)** - Recomendado (mais leve e rápido)
- 🔶 **[XAMPP](https://www.apachefriends.org/)**
- 💙 **[WAMP](https://www.wampserver.com/)**
- 🐳 **[Laravel Sail](https://laravel.com/docs/sail)** - Para ambiente Docker

### Configuração de Porta MySQL:
Por padrão, uso a porta **3307**, mas você pode configurar qualquer porta no `.env`:
```dotenv
DB_PORT=3306  # Porta padrão
DB_PORT=3307  # Porta alternativa
```

---

## 🔄 Comandos Úteis

### Desenvolvimento:
```bash
# Limpar caches
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Gerar novas migrações
php artisan make:migration create_nova_tabela

# Criar novos seeders
php artisan make:seeder NovoSeeder

# Executar seeders específicos
php artisan db:seed --class=NovoSeeder
```

### Produção:
```bash
# Otimizar aplicação
php artisan optimize

# Cache de configuração
php artisan config:cache

# Cache de rotas
php artisan route:cache
```

---

## 📋 Checklist Pós-Instalação

Após executar `php artisan app:install --fresh` e `php artisan serve`:

- [ ] ✅ Sistema acessível em `http://localhost:8000`
- [ ] ✅ Banco de dados criado e populado
- [ ] ✅ Categorias padrão visíveis na interface
- [ ] ✅ Demandas de exemplo carregadas
- [ ] ✅ Sistema de semáforo funcionando
- [ ] ✅ Filtros e paginação operacionais
- [ ] ✅ Todos os testes passando (`php artisan test`)

---

## 🆘 Solução de Problemas

### Erro de conexão com banco:
```bash
# Verificar se o MySQL está rodando
# Confirmar credenciais no .env
# Executar:
php artisan config:clear
```

### Permissões de arquivo:
```bash
# Linux/Mac
chmod -R 775 storage
chmod -R 775 bootstrap/cache

# Windows (executar como administrador)
icacls storage /grant Users:(OI)(CI)F /T
```

### Porta em uso:
```bash
# Usar porta alternativa
php artisan serve --port=8080
```

---

## 📞 Suporte

Para dúvidas ou problemas:
1. Verifique os logs em `storage/logs/laravel.log`
2. Execute `php artisan test` para validar a instalação
3. Confirme as configurações do `.env`
4. Consulte a documentação oficial do [Laravel](https://laravel.com/docs)

---

**Desenvolvido com ❤️ usando Laravel**
