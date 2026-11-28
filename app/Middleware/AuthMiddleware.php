<?php

declare(strict_types=1);

namespace LibraryManager\Middleware;

use LibraryManager\Core\Request;
use LibraryManager\Core\Session;

/**
 * Exige autenticacao (usuario na sessao).
 *
 * Estrutura inicial: sera ativado nas rotas privadas a partir da Fase 2
 * (autenticacao e usuarios), quando a rota /login existir.
 */
final class AuthMiddleware implements MiddlewareInterface
{
    public function handle(Request $request, callable $next): void
    {
        if (Session::get('user_id') === null) {
            header('Location: /login');
            exit;
        }

        $next($request);
    }
}
