# LibraryManager 📚

Sistema de gerenciamento de biblioteca — **todas as 6 fases implementadas**.
Backend 100% em **PHP 8.3+** (MVC, sem frameworks), banco **PostgreSQL hospedado no Supabase** (PDO),
interface com **Bootstrap 5** e **Bootstrap Icons**.

---

## Requisitos

- **PHP 8.3+** com extensões: `pdo_pgsql`, `curl`, `mbstring`, `openssl`, `fileinfo`, `zip`
- **Composer 2**
- Uma conta gratuita no **[Supabase](https://supabase.com)** com um projeto criado

---

## Como rodar localmente

### 1. Instalar dependências

```bash
composer install
```

### 2. Configurar o ambiente

Copie o modelo e edite com suas credenciais:

```bash
copy .env.example .env
```

Edite o `.env` com os dados do seu projeto Supabase
(Dashboard → projeto → botão **Connect** → **Session pooler** → formato **URI**):

```env
DB_HOST=aws-0-XXXX.pooler.supabase.com
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=postgres.XXXXXXXX
DB_PASSWORD=sua_senha
DB_SSLMODE=require
```

> ⚠️ Use sempre o **Session pooler** (porta 5432) — o Direct connection é IPv6 no
> plano grátis e não conecta em redes domésticas IPv4.

### 3. Aplicar as migrações do banco

```bash
php database/migrate.php           # aplica as migrações pendentes
php database/migrate.php --status  # mostra o que já foi aplicado
```

### 4. Iniciar o servidor

```bash
php -S localhost:8000 -t public
```

Acesse **http://localhost:8000**

> Para Apache, aponte o DocumentRoot para a pasta `public/` (o `.htaccess` já
> está configurado com reescrita de URLs).

---

## Deploy no Render

O projeto inclui `Dockerfile` e `render.yaml` para publicar como serviço web PHP
com Apache. O banco continua sendo PostgreSQL no Supabase.

1. Envie o projeto para um repositório GitHub. O `.env` e os logs locais estão
   ignorados pelo Git e pelo Docker; não os force para o repositório.
2. No Render, crie um **Blueprint** e conecte o repositório. O Render usará o
   `render.yaml` para criar o serviço web.
3. Quando solicitado, configure `DB_HOST`, `DB_USERNAME` e `DB_PASSWORD` com as
   credenciais do **Session pooler** do Supabase. As demais variáveis do banco
   já têm valores definidos no Blueprint.
4. Antes de usar o app, aplique as migrações no banco. Em uma máquina com PHP
   8.3+ e `pdo_pgsql`, configure localmente as mesmas variáveis `DB_*` e rode:

   ```bash
   php database/migrate.php
   ```

   O comando é idempotente e aplica somente migrações pendentes. Não coloque
   credenciais no código nem no GitHub.
5. Após o deploy, acesse a URL fornecida pelo Render. A rota `/login` é usada
   pelo Render para verificar a saúde do serviço.

O serviço é configurado no plano gratuito do Render. Nesse plano, o serviço
pode entrar em suspensão após inatividade e demorar para responder ao primeiro
acesso. As contas iniciais vêm da migração 013; redefina suas senhas antes de
usar o sistema com dados reais.

---

## Usuários iniciais (seed da migração 013)

| Perfil | E-mail |
|--------|--------|
| admin | `admin@library.local` |
| librarian | `bibliotecario@library.local` |

> A migração 013 inclui hashes de senhas iniciais fixas. Redefina as senhas
> para valores fortes e únicos antes de disponibilizar o sistema; não use
> credenciais padrão em produção nem as compartilhe em documentação.

---

## Fases implementadas

| Fase | Módulo | Rotas principais |
|------|--------|------------------|
| **F1** | Estrutura base, infra, dashboard | `/` |
| **F2** | Usuários e permissões | `/login`, `/logout`, `/admin/users/*`, `/admin/roles/*` |
| **F3** | Acervo (livros, autores, categorias, editoras) | `/livros/*`, `/autores/*`, `/categorias/*`, `/editoras/*` |
| **F4** | Exemplares e leitores | `/exemplares/*`, `/leitores/*` |
| **F5** | Empréstimos e devoluções | `/emprestimos/*`, `/devolucoes/*` |
| **F6** | Relatórios e indicadores com gráficos | `/relatorios` |

Acesso a áreas privadas requer login. A área administrativa (`/admin/*`) exige perfil `admin`.

---

## Estrutura do projeto

```
├── app/
│   ├── Controllers/       # 14 controllers (Home, Auth, Users, Roles, Books, Authors, Categories, Publishers, Copies, Readers, Loans, Returns, Reports)
│   ├── Models/            # 11 models (Book, Author, Category, Publisher, Copy, Reader, User, Role, Loan, ReturnRecord)
│   ├── Middleware/        # AuthMiddleware, CsrfMiddleware, AdminMiddleware
│   └── Views/
│       ├── layouts/       # main.php, guest.php
│       ├── partials/      # sidebar.php, topbar.php, flash.php
│       ├── auth/          # login
│       ├── home/          # dashboard com gráficos Chart.js
│       ├── users/, roles/ # F2
│       ├── books/, authors/, categories/, publishers/  # F3
│       ├── copies/, readers/    # F4
│       ├── loans/, returns/     # F5
│       └── reports/              # F6
├── core/                  # núcleo do framework (App, Router, Route, Request, View, Session, Csrf, Database, Env, Config)
├── config/                # app.php, database.php
├── routes/web.php         # rotas GET/POST com middleware de auth e CSRF
├── public/                # index.php (front controller), css/, js/, .htaccess
├── database/
│   ├── migrate.php        # executor de migrações (CLI)
│   └── migrations/        # 000..013 (SQL PostgreSQL + seed)
├── docs/                  # ANALISE_REQUISITOS.md
├── storage/logs/          # logs da aplicação
├── .env                   # credenciais (NÃO versionar)
├── .env.example           # modelo de ambiente
└── composer.json          # PSR-4: LibraryManager\ → app/, LibraryManager\Core\ → core/
```

---

## Banco de dados (14 migrações aplicadas)

| Migração | Tabela | Descrição |
|----------|--------|-----------|
| 000 | `set_updated_at()` | Função/trigger que mantém `updated_at` automático |
| 001 | `roles` | Perfis de acesso (admin, librarian) |
| 002 | `users` | Usuários do sistema (senha com `password_hash`) |
| 003 | `authors` | Autores |
| 004 | `categories` | Categorias |
| 005 | `publishers` | Editoras |
| 006 | `books` | Livros do acervo |
| 007 | `book_authors` | Livro ↔ autor (N:N) |
| 008 | `book_categories` | Livro ↔ categoria (N:N) |
| 009 | `copies` | Exemplares físicos |
| 010 | `readers` | Leitores |
| 011 | `loans` | Empréstimos |
| 012 | `returns` | Devoluções |
| 013 | `seed` | Perfis + 2 usuários padrão |

A tabela `migrations` registra o que já foi aplicado (migrações são *forward-only*).

---

## Segurança implementada

- **PDO com prepared statements** em 100% das consultas (sem concatenação em SQL)
- **CSRF token** em todos os formulários de mutação + validação no servidor (`CsrfMiddleware`)
- **Sessões seguras** (`httponly`, `samesite`, id regenerado no login para prevenir fixation)
- **Escape de saída** (`e()`) contra XSS em todas as views
- **Validação no backend** + sanitização de entrada em todos os formulários
- **Middleware de permissões** (`AuthMiddleware`, `AdminMiddleware`) por rota
- **Senhas** com `password_hash()` / `password_verify()` (bcrypt)
- **Referencial integrity** com chaves estrangeiras e `ON DELETE RESTRICT/CASCADE`
- `.env` fora do versionado (`.gitignore`)

---

## Verificação final

| Verificação | Status |
|-------------|--------|
| PHP 8.3 funcionando | ✅ |
| Conexão com o Supabase (PostgreSQL 17.12) | ✅ |
| Migrações aplicadas (14/14) | ✅ |
| Login / logout | ✅ |
| CRUD: usuários, perfis, livros, autores, categorias, editoras, exemplares, leitores | ✅ |
| Empréstimos com validação de negócio | ✅ |
| Devoluções com transação (exemplar liberado) | ✅ |
| Relatórios com gráficos (Chart.js) | ✅ |
| Sintaxe PHP: 0 erros em todos os arquivos | ✅ |
| Estrutura MVC organizada (PSR-4 + Composer) | ✅ |

---

## Próximos passos (opcional)

O sistema está completo para uso em produção local. Sugestões de melhorias futuras:
- Exportar relatórios para PDF/Excel
- Notificações de empréstimos atrasados por e-mail
- Histórico completo de empréstimos por leitor
- Reservas de exemplares
- Multi-idioma (i18n)