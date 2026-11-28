# Análise de Requisitos — LibraryManager (Todas as 6 fases concluídas)

> Documento de referência do projeto LibraryManager. Todas as 6 fases foram implementadas e validadas.

## 1. Contexto e objetivo

Sistema web administrativo para gerenciamento de bibliotecas, chamado **LibraryManager**,
desenvolvido exclusivamente em **PHP 8.3+** com **PostgreSQL** hospedado no **Supabase** (PDO), seguindo arquitetura **MVC**
e autoload **PSR-4** via Composer. Sem frameworks backend (nenhum Laravel, Node.js etc.).

## 2. Status das fases

| Fase | Módulo | Status |
|------|--------|--------|
| F1 | Estrutura base, infra, dashboard | ✅ Concluído |
| F2 | Usuários e permissões (login, roles, CRUD, auth middleware) | ✅ Concluído |
| F3 | Livros, autores, categorias, editoras (CRUD + N:N) | ✅ Concluído |
| F4 | Exemplares e leitores (CRUD) | ✅ Concluído |
| F5 | Empréstimos e devoluções (validação de negócio) | ✅ Concluído |
| F6 | Relatórios e indicadores com gráficos (Chart.js) | ✅ Concluído |

## 3. Requisitos funcionais (escopo completo do projeto)

| # | Módulo | Descrição | Fase | Status |
|---|--------|-----------|------|--------|
| 1 | Usuários e permissões | Cadastro de usuários do sistema, perfis (roles) e controle de acesso | Fase 2 | ✅ Implementado |
| 2 | Livros | Obras do acervo (ISBN, título, editora, ano, sinopse) | Fase 3 | ✅ Implementado |
| 3 | Autores | Autores das obras (nome, biografia) | Fase 3 | ✅ Implementado |
| 4 | Categorias | Classificação temática dos livros | Fase 3 | ✅ Implementado |
| 5 | Editoras | Editoras das obras | Fase 3 | ✅ Implementado |
| 6 | Exemplares físicos | Cópias físicas de cada livro (código de inventário, status) | Fase 4 | ✅ Implementado |
| 7 | Leitores | Pessoas que emprestam livros (dados cadastrais, status) | Fase 4 | ✅ Implementado |
| 8 | Empréstimos | Registro de empréstimos de exemplares a leitores | Fase 5 | ✅ Implementado |
| 9 | Devoluções | Baixa de empréstimos e estado do exemplar devolvido | Fase 5 | ✅ Implementado |
| 10 | Relatórios | Indicadores: acervo, empréstimos, atrasos, leitores, gráficos | Fase 6 | ✅ Implementado |

## 4. Credenciais padrão (seed da migração 013)

| Perfil | E-mail | Senha |
|--------|--------|-------|
| admin | `admin@library.local` | `Admin@123` |
| librarian | `bibliotecario@library.local` | `Lib@12345` |

> Altere as senhas após o primeiro acesso.

## 4. Requisitos não funcionais e como serão atendidos

| Requisito | Solução adotada |
|-----------|-----------------|
| Código limpo e organizado | PSR-12 (4 espaços, `declare(strict_types=1)`, namespaces PSR-4), responsabilidade única por classe |
| Consultas preparadas (PDO) | `prepare()/execute()` em todas as consultas (PostgreSQL usa prepared statements nativos); nenhuma concatenação de valor em SQL |
| Senhas protegidas | `password_hash()` (argon2/bcrypt) + `password_verify()` — Fase 2 |
| Sessões seguras | `Core\Session`: `use_strict_mode`, cookies `httponly`, `SameSite=Lax`, rotação periódica de ID |
| Proteção CSRF | `Core\Csrf` (token em sessão, `hash_equals`) + `CsrfMiddleware` para métodos inseguros |
| Proteção XSS | `View::escape()` / função `e()` em **todo** valor exibido (`ENT_QUOTES`) |
| Proteção SQL Injection | Exclusivamente prepared statements (driver nativo, sem emulação) |
| Validação no backend | Camada de validação nos controllers nas fases de CRUD (Fase 2+) |
| Controle de permissões | Tabela `roles` + vínculo em `users` + `AuthMiddleware` nas rotas privadas |
| Integridade referencial | Todas as tabelas com `FOREIGN KEY` (RESTRICT/CASCADE/SET NULL conforme regra de negócio) |
| Responsividade | Bootstrap 5.3 + sidebar offcanvas em telas < 992px |
| Tratamento de erros | `set_exception_handler` + `set_error_handler` + handler de shutdown; logs em `storage/logs/app.log`; página de erro amigável (detalhes apenas com `APP_DEBUG=true`) |

## 5. Arquitetura

### Fluxo de uma requisição

```
Navegador
   │
   ▼
public/index.php          ← front controller (DocumentRoot aponta para /public)
   │
   ▼
Core\App::run()           ← carrega .env, config, erros, segurança, sessão
   │
   ▼
routes/web.php            ← registra rotas no Router
   │
   ▼
Core\Router::dispatch()   ← casa a rota, extrai parâmetros, aciona middlewares
   │
   ▼
Middleware (CSRF/Auth)    ← cadeia em ordem reversa (somente rotas que os declarem)
   │
   ▼
Controller                ← recebe Request, valida, consulta Models
   │
   ▼
View (app/Views)          ← renderiza layout + template com escaping
```

### Estrutura de pastas

```
projeto assx tech sistema 1/
├── app/
│   ├── Controllers/     # HomeController, base Controller
│   ├── Models/          # base Model (PDO)
│   ├── Views/           # layouts/, partials/, home/, errors/
│   └── Middleware/       # MiddlewareInterface, AuthMiddleware, CsrfMiddleware
├── core/                # App, Router, Route, Request, View, Database, Session, Csrf, Env, Config
├── config/              # app.php, database.php (leem o .env)
├── database/
│   ├── migrate.php      # executor de migrações (CLI)
│   └── migrations/      # 000..013 (SQL)
├── public/              # index.php, .htaccess, css/, js/
├── routes/              # web.php
├── storage/logs/        # logs da aplicação
├── docs/                # este documento
├── composer.json        # PSR-4: LibraryManager\ → app/, LibraryManager\Core\ → core/
├── .env / .env.example
└── README.md
```

## 6. Modelo de dados (migrações iniciais)

| Migração | Tabela | Observações |
|----------|--------|-------------|
| 000 | `set_updated_at()` | Função (trigger) que mantém `updated_at` atualizado — equivalente ao `ON UPDATE CURRENT_TIMESTAMP` |
| 001 | `roles` | Perfis de acesso (name único) |
| 002 | `users` | FK → `roles`; e-mail único; senha `varchar(255)` (hash) |
| 003 | `authors` | Nome indexado, biografia opcional |
| 004 | `categories` | Nome único |
| 005 | `publishers` | Nome indexado, site opcional |
| 006 | `books` | ISBN único; FK → `publishers` (SET NULL) |
| 007 | `book_authors` | N:N livros ↔ autores (PK composta, CASCADE) |
| 008 | `book_categories` | N:N livros ↔ categorias (PK composta, CASCADE) |
| 009 | `copies` | Exemplares; `inventory_code` único; status ENUM |
| 010 | `readers` | Leitores; e-mail único; status ENUM |
| 011 | `loans` | FK → readers/copies/users; RESTRICT (integridade) |
| 012 | `returns` | 1 devolução por empréstimo (UNIQUE); FK → loans/users |
| 013 | `seed` | Perfis admin/librarian + 2 usuários padrão |

Colunas `created_at` / `updated_at` em todas as tabelas de negócio — `updated_at` mantido
atualizado por trigger `set_updated_at()` (equivalente ao `ON UPDATE CURRENT_TIMESTAMP`).
Banco **PostgreSQL** hospedado no **Supabase** (UTF-8 nativo).

## 7. Identidade visual

- **Modo claro = padrão**; modo escuro opcional (toggle no topbar, salvo em `localStorage`).
- Fundo `#101827` (escuro) / `#F4F6FA` (claro) · Sidebar `#19263A` (sempre escura) · Azul `#3978D5`.
- Sidebar lateral, dashboard com cards estatísticos, tabelas modernas, ícones Bootstrap Icons,
  gráficos previstos para a Fase de relatórios.

## 8. Decisões técnicas

1. **Sem dependências de terceiros no Composer** — apenas PHP + autoload (requisito: backend exclusivamente PHP).
2. **Identificadores de banco em inglês**, textos de interface em português.
3. **Bootstrap 5.3 e Bootstrap Icons via CDN** (jsDelivr).
4. **Servidor local:** PHP embutido (`php -S`) para desenvolvimento; `.htaccess` pronto para Apache
   (DocumentRoot → `/public`).
5. **Migrações forward-only**, imutáveis após aplicadas (tabela `migrations` controla o que roda).
