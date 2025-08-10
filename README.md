# 📦 app-demandas

Sistema Laravel para gerenciamento de **categorias** e **demandas** com API REST, migrations automáticas e seeders.  
Conta com um comando de instalação que prepara todo o ambiente, incluindo criação do banco de dados, rodando migrations e populando dados iniciais.

---

## 📸 Modelo do Sistema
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
 ├── Models/              # Modelos do Eloquent
 │    ├── Categoria.php
 │    ├── Demanda.php
 │    ├── Configuracao.php
 │    └── User.php
database/
 ├── factories/           # Fábricas para gerar dados fake
 ├── migrations/          # Estrutura do banco
 └── seeders/             # População inicial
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

> 💡 Você pode alterar `DB_PORT` para outra porta, como `3006`, que o comando de instalação reconhecerá automaticamente.

---

## 🛠️ Instalação Automática
Este projeto possui um comando **customizado** para criar o banco de dados, rodar migrations e seeders automaticamente.

```bash
php artisan app:install --fresh
```

### O que este comando faz:
1. Cria o arquivo `.env` a partir do `.env.example` se não existir.
2. Gera a `APP_KEY` automaticamente.
3. Cria o banco de dados (se MySQL e permissões permitirem).
4. Executa as migrations (`migrate` ou `migrate:fresh`).
5. Executa os seeders para popular dados iniciais.
6. Limpa caches de configuração e rotas.

---

## 🔍 Funcionalidades Principais

### 1. Limite Mensal
- Configuração de um limite de gastos mensal.
- Soma automática de todas as demandas do mês atual.
- Sistema calcula percentual gasto.

### 2. Sistema de Semáforos
Indicador visual para mostrar a proximidade do limite mensal:

- 🟢 **Verde** → Abaixo de 70% do limite.
- 🟡 **Amarelo** → Entre 70% e 100% do limite.
- 🔴 **Vermelho** → Ultrapassou o limite.

> É possível **configurar a porcentagem de infração** que define a partir de quando o alerta começa.

### 3. Aviso de Infração
Caso o valor total do mês ultrapasse o limite, o sistema exibe um alerta informando que o limite foi excedido.

### 4. Filtros e Paginação
- Filtro por **data específica** ou **período**.
- Filtro por **categoria**.
- Paginação com número de itens configurável (`per_page`).

### 5. API REST
Endpoints para **categorias** e **demandas**, permitindo integração externa.

---

## 🔌 Rotas Disponíveis

### **Categorias**
| Método  | Endpoint               | Descrição                               |
|---------|------------------------|-----------------------------------------|
| GET     | /api/categorias?only_active=1 | Lista categorias ativas                 |
| POST    | /api/categorias        | Criar categoria                         |
| DELETE  | /api/categorias/{id}   | Desativar categoria                     |

### **Demandas**
| Método  | Endpoint                       | Descrição                               |
|---------|--------------------------------|-----------------------------------------|
| GET     | /api/demandas?start=YYYY-MM-DD&end=YYYY-MM-DD | Lista demandas filtrando por período    |
| POST    | /api/demandas                  | Criar demanda                           |
| DELETE  | /api/demandas/{id}              | Desativar demanda                       |

---

## 📊 Dados criados pelo Seeder
Ao rodar `php artisan app:install --fresh`, os dados iniciais criados serão:

**Categorias**
```json
[
  { "id": 1, "name": "Alimentação", "is_active": 1 },
  { "id": 2, "name": "Transporte", "is_active": 1 },
  { "id": 3, "name": "Lazer", "is_active": 1 }
]
```

**Demandas**
```json
[
  { "id": 1, "name": "Almoço", "amount": 35.90, "currency": "BRL", "spent_at": "2025-08-01", "category_id": 1, "is_active": 1 },
  { "id": 2, "name": "Passagem de ônibus", "amount": 5.50, "currency": "BRL", "spent_at": "2025-08-02", "category_id": 2, "is_active": 1 }
]
```

---

## 💡 Justificativa Técnica

Optei pelo **Laravel** porque é um framework que domino e que oferece **arquitetura MVC**, que era requisito.  
Apesar de eu considerar que em **WordPress** seria mais rápido desenvolver, a necessidade de **MVC** e a facilidade de manter uma aplicação organizada me fizeram escolher Laravel.

Também aproveitei o poder do framework para:
- Criar **testes automatizados** para as rotas e renderizações, evitando a necessidade de testar manualmente.
- Utilizar o **Eloquent** para manipulação de dados de forma limpa.
- Criar um **comando Artisan customizado** para instalação, deixando o setup simples e rápido.
- Garantir **resiliência e escalabilidade** mesmo sendo um MVP, prevenindo problemas caso novas features sejam adicionadas.

Usei um pouco de **JavaScript puro** apenas para garantir a resiliência de alguns campos.  
Optei por **não fazer requisições assíncronas (AJAX)** para garantir que tudo fosse 100% eficaz de forma simples, já que não era necessário criar uma UI super avançada.

Recomendo utilizar **XAMPP, WAMP ou Laragon**.  
Eu utilizo a porta **3307**, mas você pode usar a padrão **3306** ou a que preferir — basta configurar no `.env`.

---

## 🧪 Testes
O projeto já vem com testes automáticos para as APIs de **categorias** e **demandas**.

Rodar testes:
```bash
php artisan test
```

---

## 📌 Observações
- Todos os testes devem passar após a instalação (`php artisan app:install --fresh`).
- Caso altere `.env`, execute:
```bash
php artisan config:clear
```
