
# 📦 app-demandas

Sistema Laravel para gerenciamento de **categorias** e **demandas** com API REST, migrations automáticas, seeders e funcionalidades de controle financeiro com indicadores visuais (semáforos).  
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

> 💡 Você pode alterar `DB_PORT` para outra porta, como `3307`, que o comando de instalação reconhecerá automaticamente.

---

## 🛠️ Instalação Automática
Este projeto possui um comando **customizado** para criar o banco de dados, rodar migrations e seeders automaticamente.

```bash
php artisan app:install --fresh
```

### O que este comando faz:
1. Cria o `.env` (caso não exista) a partir do `.env.example`
2. Gera a **APP_KEY**
3. Cria o banco de dados (se possível)
4. Executa migrations (ou `migrate:fresh` se usado `--fresh`)
5. Executa seeders
6. Limpa caches e atualiza configurações

---

## 🔌 Funcionalidades

### **1. Controle de Limite Mensal**
- O sistema armazena um **valor limite mensal** configurado pelo usuário.
- Todas as demandas registradas no mês somam para este limite.

### **2. Sistema de Semáforos**
Indicador visual para mostrar a proximidade do limite mensal:
- 🟢 **Verde** → Abaixo de 70% do limite.
- 🟡 **Amarelo** → Entre 70% e 100% do limite.
- 🔴 **Vermelho** → Ultrapassou o limite.

### **3. Aviso de Infração**
- Caso o valor total do mês ultrapasse o limite, o sistema exibe um **alerta** informando que o limite foi excedido.

### **4. Filtros**
- Filtrar demandas por:
  - Período (`start` e `end`)
  - Categoria
  - Data específica

### **5. Paginação**
- Todas as listagens de demandas são paginadas para otimizar o carregamento.
- O número de itens por página pode ser controlado via query string (`?per_page=10`).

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

Optei pelo **Laravel** porque é um framework que domino e que oferece **arquitetura MVC**, que era requisito do teste.  
Apesar de eu considerar que em **WordPress** seria mais rápido desenvolver, a necessidade de **MVC** e a facilidade de manter uma aplicação organizada me fizeram escolher Laravel.

Também aproveitei o poder do framework para:
- Criar **testes automatizados** para as rotas e renderizações, evitando a necessidade de testar manualmente.
- Utilizar o **Eloquent** para manipulação de dados de forma limpa.
- Criar um **comando Artisan customizado** para instalação, deixando o setup simples e rápido.

Usei um pouco de **JavaScript puro** apenas para garantir a resiliência de alguns campos.  
Optei por **não fazer requisições assíncronas (AJAX)** para garantir que tudo fosse 100% eficaz de forma simples, já que não era necessário criar uma UI super avançada.

Além disso, escolhi o Laravel pela **facilidade de escalabilidade** caso fosse necessário.  
Mesmo sendo um **MVP**, era interessante garantir resiliência e prever possíveis novas features.

---

## 🧪 Testes
O projeto já vem com testes automáticos para as APIs de **categorias** e **demandas**.

Rodar testes:
```bash
php artisan test
```

---

## 📌 Observações
- Recomendo utilizar **XAMPP**, **Wamp** ou **Laragon** para rodar localmente.
- Eu utilizo a porta `3307`, mas você pode usar a padrão `3306` ou qualquer outra, basta ajustar no `.env`.
- Todos os testes devem passar após a instalação (`php artisan app:install --fresh`).
- Caso altere `.env`, execute:
```bash
php artisan config:clear
```
