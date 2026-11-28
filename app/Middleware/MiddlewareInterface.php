<?php

declare(strict_types=1);

namespace LibraryManager\Middleware;

use LibraryManager\Core\Request;

/**
 * Contrato de todos os middlewares da aplicacao.
 */
interface MiddlewareInterface
{
    /**
     * Processa a requisicao e, se permitido, chama o proximo da cadeia.
     *
     * @param callable(Request): void $next
     */
    public function handle(Request $request, callable $next): void;
}
