# Capela — Sistema de Gestão Paroquial

Sistema web para a gestão de uma capela/paróquia, desenvolvido em **Laravel 10**. Reúne em um só lugar o controle de dízimos, doações, contas, eventos e catequese.

## Funcionalidades

| Módulo | O que faz |
|---|---|
| **Dízimo** | Cadastro e consulta de dizimistas e lançamento, edição e exclusão de dízimos |
| **Doações** | Cadastro de doadores e registro, edição e exclusão de doações |
| **Contas** | Cadastro, consulta, atualização e exclusão de contas |
| **Eventos** | Cadastro e consulta de eventos |
| **Catequese** | Turmas, catequistas, catequizandos (dados, endereço, responsável e contato), encontros e controle de faltas |
| **Autenticação** | Login, cadastro, recuperação de senha, perfil e 2FA (via Jetstream/Fortify) |

Todas as telas do sistema exigem login. Depois de autenticar, o usuário vai para `/dashboard`.

## Tecnologias

- **Backend:** PHP 8.2, Laravel 10, Jetstream, Livewire 2, Sanctum
- **Frontend:** Vite 2, Vue 3, Tailwind CSS, Bootstrap 5, jQuery, Alpine.js
- **Banco de dados:** MariaDB 10.11 (compatível com MySQL)
- **Ambiente:** Docker Compose (PHP + Apache, MariaDB, Node e phpMyAdmin)

---

## Rodando com Docker (recomendado)

### Pré-requisitos

- [Docker Desktop](https://www.docker.com/products/docker-desktop/) instalado **e aberto**. Espere aparecer *Engine running*.
- Git

Você **não** precisa ter PHP, Composer, Node ou MySQL instalados na máquina: tudo roda dentro dos containers.

### Serviços

| Serviço | Container | Endereço | Descrição |
|---|---|---|---|
| `app` | `capela-app` | http://localhost:8000 | Aplicação Laravel (PHP 8.2 + Apache) |
| `node` | `capela-node` | http://localhost:5173 | Servidor do Vite (assets com hot reload) |
| `db` | `capela-db` | `localhost:3307` | Banco MariaDB |
| `phpmyadmin` | `capela-phpmyadmin` | http://localhost:8080 | Interface web para o banco |

### Primeira execução

```bash
# 1. Crie o arquivo de ambiente
cp .env.example .env          # no PowerShell: Copy-Item .env.example .env

# 2. Construa e suba os containers
docker compose up -d --build

# 3. Instale as dependências PHP
docker compose exec app composer install

# 4. Gere a chave da aplicação e o link do storage
docker compose exec app php artisan key:generate
docker compose exec app php artisan storage:link

# 5. Crie as tabelas e popule os dados iniciais
docker compose exec app php artisan migrate --seed
```

Ou, se preferir rodar tudo em um único comando via `Makefile`:

```bash
make setup
```

Depois disso, acesse **http://localhost:8000**.

> **Sobre o banco de dados:** na **primeira** vez que o container `db` sobe, o MariaDB cria automaticamente o banco `bancocapela` e o usuário `capela`. As tabelas e os dados iniciais (como os anos de catequese e o usuário padrão de desenvolvimento) são criados via `php artisan migrate --seed`. Os dados ficam guardados no volume `db-data` e continuam lá quando os containers são parados ou recriados.

> **Sobre o frontend:** o container `node` roda `npm install` e `npm run dev` sozinho ao subir. A primeira vez pode demorar alguns minutos. Acompanhe com `docker compose logs -f node`.

### Dia a dia

```bash
docker compose up -d        # sobe o ambiente
docker compose stop         # para os containers (mantém tudo)
docker compose down         # remove os containers (o banco continua no volume)
docker compose ps           # status dos containers
docker compose logs -f app  # logs de um serviço (app, db, node, phpmyadmin)
```

### Comandos úteis

```bash
# Artisan
docker compose exec app php artisan migrate
docker compose exec app php artisan route:list
docker compose exec app php artisan tinker
docker compose exec app php artisan optimize:clear   # limpa caches (config, rotas, views)

# Composer
docker compose exec app composer require vendor/pacote

# NPM
docker compose exec node npm install pacote
docker compose exec node npm run build     # gera os assets de produção em public/build

# Terminal dentro do container
docker compose exec app bash

# Cliente MySQL dentro do container do banco
docker compose exec db mariadb -u root -proot bancocapela
```

### Acesso ao banco

| | De dentro do Docker (Laravel) | Do Windows (DBeaver, HeidiSQL, Workbench...) |
|---|---|---|
| Host | `db` | `localhost` |
| Porta | `3306` | `3307` |
| Banco | `bancocapela` | `bancocapela` |
| Usuário / senha | `capela` / `capela` | `capela` / `capela` ou `root` / `root` |

A porta exposta no Windows é **3307** para não conflitar com um MySQL local (por exemplo, o do XAMPP).

### Recriar o banco do zero

Para descartar todos os dados e recriar as tabelas e dados iniciais:

```bash
docker compose exec app php artisan migrate:fresh --seed
```

Ou via `Makefile`:

```bash
make fresh
```

> ⚠️ `migrate:fresh` apaga **definitivamente** todos os dados do banco. Se quiser guardar um backup antes:
> ```bash
> docker compose exec db mariadb-dump -u root -proot bancocapela > backup.sql
> ```

---

## Acesso ao sistema

Em ambiente local (`APP_ENV=local`), o comando `php artisan migrate --seed` cria automaticamente um usuário padrão:

- **E-mail:** `admin@capela.local`
- **Senha:** `password`

Você também pode:

- **Criar um novo usuário** em http://localhost:8000/register
- **Redefinir a senha** de um usuário existente pelo Tinker:

  ```bash
  docker compose exec app php artisan tinker
  >>> $u = App\Models\User::where('email', 'seu@email.com')->first();
  >>> $u->password = Hash::make('nova-senha'); $u->save();
  ```

Como o `MAIL_MAILER=log`, os e-mails (por exemplo, o de recuperação de senha) não são enviados de verdade: eles ficam registrados em `storage/logs/laravel.log`.

---

## Estrutura do projeto

```
.
├── app/
│   ├── Http/Controllers/     # Controllers de cada módulo (dízimo, doações, catequese...)
│   ├── Models/               # Models Eloquent
│   └── Repositories/         # Repositórios
├── database/
│   ├── migrations/           # Migrations
│   └── seeders/              # Seeders (anos de catequese e usuário inicial de dev)
├── docker/
│   └── php/Dockerfile        # Imagem PHP 8.2 + Apache + Composer
├── resources/
│   ├── views/                # Telas Blade, separadas por módulo
│   ├── js/ e css/            # Assets compilados pelo Vite
├── routes/web.php            # Rotas da aplicação
├── docker-compose.yml        # Definição dos serviços
└── .env.example              # Modelo de variáveis de ambiente
```

---

## Solução de problemas

| Problema | Solução |
|---|---|
| `error during connect ... dockerDesktopLinuxEngine` | O Docker Desktop não está aberto. Abra-o e espere o *Engine running*. |
| `Bind for 0.0.0.0:8000 failed: port is already allocated` | Outra aplicação está usando a porta. Pare essa aplicação ou troque a porta da esquerda em `docker-compose.yml` (ex.: `"8001:80"`). |
| `Vite manifest not found` ou página sem estilo | O container `node` ainda está instalando dependências ou caiu. Veja `docker compose logs -f node`. |
| `SQLSTATE[HY000] [2002] Connection refused` | O banco ainda está inicializando (importando o dump). Aguarde alguns segundos e confira `docker compose logs db`. |
| `SQLSTATE[HY000] [1045] Access denied` | O volume do banco foi criado com outra configuração. Recrie com `docker compose down -v` e depois `docker compose up -d`. |
| `No application encryption key has been specified` | Rode `docker compose exec app php artisan key:generate`. |
| Alterei o `.env` e nada mudou | Rode `docker compose exec app php artisan optimize:clear`. |
| Páginas lentas | Projetos dentro do OneDrive ou de pastas sincronizadas ficam lentos com Docker no Windows. Prefira uma pasta local, como `C:\dev\laravelCapela`. |

---

## Rodando sem Docker (XAMPP)

Também é possível rodar com o XAMPP (PHP 8.2 + MySQL/MariaDB) e o Node instalados localmente:

1. Inicie o MySQL pelo painel do XAMPP e crie um banco vazio chamado `bancocapela` pelo phpMyAdmin.
2. Copie `.env.example` para `.env` e ajuste `DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_USERNAME=root` e `DB_PASSWORD=`.
3. Rode:
   ```bash
   composer install
   npm install
   php artisan key:generate
   php artisan storage:link
   php artisan migrate --seed
   ```
4. Em dois terminais: `php artisan serve` e `npm run dev`. Acesse http://localhost:8000.
