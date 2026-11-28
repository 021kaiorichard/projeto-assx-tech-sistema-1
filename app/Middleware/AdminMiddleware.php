<?php

declare(strict_types=1);

namespace LibraryManager\Middleware;

use LibraryManager\Core\Request;
use LibraryManager\Core\Session;
use LibraryManager\Core\View;

/**
 * Exige autenticacao E perfil administrativo (role "admin").
 */
final class AdminMiddleware implements MiddlewareInterface
{
    public function handle(Request $request, callable $next): void
    {
        if (Session::get('user_id') === null) {
            header('Location: /login');
            exit;
        }

        if (Session::get('user_role') !== 'admin') {
            http_response_code(403);
            View::error(403, 'Esta area e restrita ao perfil administrador.');

            return;
        }

        $next($request);
    }
}
