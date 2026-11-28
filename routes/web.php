<?php

declare(strict_types=1);

use LibraryManager\Controllers\AuthController;
use LibraryManager\Controllers\AuthorsController;
use LibraryManager\Controllers\BooksController;
use LibraryManager\Controllers\CategoriesController;
use LibraryManager\Controllers\CopiesController;
use LibraryManager\Controllers\HomeController;
use LibraryManager\Controllers\LoansController;
use LibraryManager\Controllers\PublishersController;
use LibraryManager\Controllers\ReadersController;
use LibraryManager\Controllers\ReportsController;
use LibraryManager\Controllers\ReturnsController;
use LibraryManager\Controllers\RolesController;
use LibraryManager\Controllers\UsersController;
use LibraryManager\Core\Router;
use LibraryManager\Middleware\AdminMiddleware;
use LibraryManager\Middleware\AuthMiddleware;
use LibraryManager\Middleware\CsrfMiddleware;

/**
 * Rotas da aplicacao.
 *
 * Formato: $router->get('/caminho', [Controller::class, 'acao'])->middleware(...);
 * Toda rota de mutacao (POST/PUT/PATCH/DELETE) passa pelo CsrfMiddleware.
 */
return static function (Router $router): void {
    // ---------- Publico ----------
    $router->get('/login', [AuthController::class, 'showLogin']);
    $router->post('/login', [AuthController::class, 'login'])
        ->middleware(CsrfMiddleware::class);

    // ---------- Privado ----------
    $router->get('/', [HomeController::class, 'index'])
        ->middleware(AuthMiddleware::class);

    $router->post('/logout', [AuthController::class, 'logout'])
        ->middleware(AuthMiddleware::class, CsrfMiddleware::class);

    // ---------- Fase 2: usuarios e permissoes (admin) ----------
    $router->get('/admin/users', [UsersController::class, 'index'])
        ->middleware(AdminMiddleware::class);
    $router->get('/admin/users/create', [UsersController::class, 'create'])
        ->middleware(AdminMiddleware::class);
    $router->post('/admin/users', [UsersController::class, 'store'])
        ->middleware(AdminMiddleware::class, CsrfMiddleware::class);
    $router->get('/admin/users/{id}/edit', [UsersController::class, 'edit'])
        ->middleware(AdminMiddleware::class);
    $router->post('/admin/users/{id}', [UsersController::class, 'update'])
        ->middleware(AdminMiddleware::class, CsrfMiddleware::class);
    $router->post('/admin/users/{id}/delete', [UsersController::class, 'destroy'])
        ->middleware(AdminMiddleware::class, CsrfMiddleware::class);

    $router->get('/admin/roles', [RolesController::class, 'index'])
        ->middleware(AdminMiddleware::class);
    $router->get('/admin/roles/create', [RolesController::class, 'create'])
        ->middleware(AdminMiddleware::class);
    $router->post('/admin/roles', [RolesController::class, 'store'])
        ->middleware(AdminMiddleware::class, CsrfMiddleware::class);
    $router->get('/admin/roles/{id}/edit', [RolesController::class, 'edit'])
        ->middleware(AdminMiddleware::class);
    $router->post('/admin/roles/{id}', [RolesController::class, 'update'])
        ->middleware(AdminMiddleware::class, CsrfMiddleware::class);
    $router->post('/admin/roles/{id}/delete', [RolesController::class, 'destroy'])
        ->middleware(AdminMiddleware::class, CsrfMiddleware::class);

    // ---------- Fase 3: acervo (livros, autores, categorias, editoras) ----------
    $router->get('/livros', [BooksController::class, 'index'])->middleware(AuthMiddleware::class);
    $router->get('/livros/create', [BooksController::class, 'create'])->middleware(AuthMiddleware::class);
    $router->post('/livros', [BooksController::class, 'store'])->middleware(AuthMiddleware::class, CsrfMiddleware::class);
    $router->get('/livros/{id}/edit', [BooksController::class, 'edit'])->middleware(AuthMiddleware::class);
    $router->post('/livros/{id}', [BooksController::class, 'update'])->middleware(AuthMiddleware::class, CsrfMiddleware::class);
    $router->post('/livros/{id}/delete', [BooksController::class, 'destroy'])->middleware(AuthMiddleware::class, CsrfMiddleware::class);

    $router->get('/autores', [AuthorsController::class, 'index'])->middleware(AuthMiddleware::class);
    $router->get('/autores/create', [AuthorsController::class, 'create'])->middleware(AuthMiddleware::class);
    $router->post('/autores', [AuthorsController::class, 'store'])->middleware(AuthMiddleware::class, CsrfMiddleware::class);
    $router->get('/autores/{id}/edit', [AuthorsController::class, 'edit'])->middleware(AuthMiddleware::class);
    $router->post('/autores/{id}', [AuthorsController::class, 'update'])->middleware(AuthMiddleware::class, CsrfMiddleware::class);
    $router->post('/autores/{id}/delete', [AuthorsController::class, 'destroy'])->middleware(AuthMiddleware::class, CsrfMiddleware::class);

    $router->get('/categorias', [CategoriesController::class, 'index'])->middleware(AuthMiddleware::class);
    $router->get('/categorias/create', [CategoriesController::class, 'create'])->middleware(AuthMiddleware::class);
    $router->post('/categorias', [CategoriesController::class, 'store'])->middleware(AuthMiddleware::class, CsrfMiddleware::class);
    $router->get('/categorias/{id}/edit', [CategoriesController::class, 'edit'])->middleware(AuthMiddleware::class);
    $router->post('/categorias/{id}', [CategoriesController::class, 'update'])->middleware(AuthMiddleware::class, CsrfMiddleware::class);
    $router->post('/categorias/{id}/delete', [CategoriesController::class, 'destroy'])->middleware(AuthMiddleware::class, CsrfMiddleware::class);

    $router->get('/editoras', [PublishersController::class, 'index'])->middleware(AuthMiddleware::class);
    $router->get('/editoras/create', [PublishersController::class, 'create'])->middleware(AuthMiddleware::class);
    $router->post('/editoras', [PublishersController::class, 'store'])->middleware(AuthMiddleware::class, CsrfMiddleware::class);
    $router->get('/editoras/{id}/edit', [PublishersController::class, 'edit'])->middleware(AuthMiddleware::class);
    $router->post('/editoras/{id}', [PublishersController::class, 'update'])->middleware(AuthMiddleware::class, CsrfMiddleware::class);
    $router->post('/editoras/{id}/delete', [PublishersController::class, 'destroy'])->middleware(AuthMiddleware::class, CsrfMiddleware::class);

    // ---------- Fase 4: exemplares e leitores ----------
    $router->get('/exemplares', [CopiesController::class, 'index'])->middleware(AuthMiddleware::class);
    $router->get('/exemplares/create', [CopiesController::class, 'create'])->middleware(AuthMiddleware::class);
    $router->post('/exemplares', [CopiesController::class, 'store'])->middleware(AuthMiddleware::class, CsrfMiddleware::class);
    $router->get('/exemplares/{id}/edit', [CopiesController::class, 'edit'])->middleware(AuthMiddleware::class);
    $router->post('/exemplares/{id}', [CopiesController::class, 'update'])->middleware(AuthMiddleware::class, CsrfMiddleware::class);
    $router->post('/exemplares/{id}/delete', [CopiesController::class, 'destroy'])->middleware(AuthMiddleware::class, CsrfMiddleware::class);

    $router->get('/leitores', [ReadersController::class, 'index'])->middleware(AuthMiddleware::class);
    $router->get('/leitores/create', [ReadersController::class, 'create'])->middleware(AuthMiddleware::class);
    $router->post('/leitores', [ReadersController::class, 'store'])->middleware(AuthMiddleware::class, CsrfMiddleware::class);
    $router->get('/leitores/{id}/edit', [ReadersController::class, 'edit'])->middleware(AuthMiddleware::class);
    $router->post('/leitores/{id}', [ReadersController::class, 'update'])->middleware(AuthMiddleware::class, CsrfMiddleware::class);
    $router->post('/leitores/{id}/delete', [ReadersController::class, 'destroy'])->middleware(AuthMiddleware::class, CsrfMiddleware::class);

    // ---------- Fase 5: emprestimos e devolucoes ----------
    $router->get('/emprestimos', [LoansController::class, 'index'])->middleware(AuthMiddleware::class);
    $router->get('/emprestimos/create', [LoansController::class, 'create'])->middleware(AuthMiddleware::class);
    $router->post('/emprestimos', [LoansController::class, 'store'])->middleware(AuthMiddleware::class, CsrfMiddleware::class);
    $router->get('/emprestimos/{id}', [LoansController::class, 'show'])->middleware(AuthMiddleware::class);
    $router->post('/emprestimos/{id}/delete', [LoansController::class, 'destroy'])->middleware(AuthMiddleware::class, CsrfMiddleware::class);

    $router->get('/devolucoes', [ReturnsController::class, 'index'])->middleware(AuthMiddleware::class);
    $router->get('/devolucoes/{loanId}/registrar', [ReturnsController::class, 'create'])->middleware(AuthMiddleware::class);
    $router->post('/devolucoes/{loanId}/registrar', [ReturnsController::class, 'store'])->middleware(AuthMiddleware::class, CsrfMiddleware::class);
    $router->post('/devolucoes/{id}/delete', [ReturnsController::class, 'destroy'])->middleware(AuthMiddleware::class, CsrfMiddleware::class);

    // ---------- Fase 6: relatorios e indicadores ----------
    $router->get('/relatorios', [ReportsController::class, 'index'])->middleware(AuthMiddleware::class);
};
