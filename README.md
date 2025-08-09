# 📦 app-demandas

Sistema Laravel para gerenciamento de **categorias** e **demandas** com API REST, migrations automáticas e seeders.  
Conta com um comando de instalação que prepara todo o ambiente, incluindo criação do banco de dados, rodando migrations e populando dados iniciais.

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
1. Limpa o cache de configuração (`config:clear`)
2. Cria o banco de dados definido no `.env`
3. Executa as migrations
4. Executa os seeders

---

## 📜 Scripts Úteis (composer.json)
- **Rodar servidor + queue + logs + vite**:
```bash
composer dev
```
- **Rodar testes**:
```bash
composer test
```
- **Rodar instalação automática**:
```bash
composer setup
```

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

## 🧪 Testes
O projeto já vem com testes automáticos para as APIs de **categorias** e **demandas**.

Rodar testes:
```bash
php artisan test
```

---

## 📌 Observações
- Todos os testes devem passar após a instalação (`php artisan app:install --fresh`).
- Seeders populam dados iniciais para facilitar o desenvolvimento.
- Caso altere `.env`, execute:
```bash
php artisan config:clear
```

---

