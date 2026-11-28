<?php

declare(strict_types=1);

namespace LibraryManager\Middleware;

use LibraryManager\Core\Csrf;
use LibraryManager\Core\Request;
use LibraryManager\Core\View;

/**
 * Valida o token CSRF em requisicoes que alteram dados
 * (POST, PUT, PATCH, DELETE).
 *
 * Estrutura inicial: sera anexado as rotas de mutacao a partir da Fase 2.
 */
final class CsrfMiddleware implements MiddlewareInterface
{
    private const UNSAFE_METHODS = ['POST', 'PUT', 'PATCH', 'DELETE'];

    public function handle(Request $request, callable $next): void
    {
        if (in_array($request->method(), self::UNSAFE_METHODS, true)) {
            $token = $request->input('_token');

            if (!Csrf::verify(is_string($token) ? $token : null)) {
                View::error(
                    419,
                    'Token de seguranca (CSRF) invalido ou expirado. Recarregue a pagina e tente novamente.'
                );

                return;
            }
        }

        $next($request);
    }
}
