<?php

/**
 * Funcoes auxiliares globais (carregadas automaticamente via Composer).
 */

declare(strict_types=1);

use LibraryManager\Core\Csrf;
use LibraryManager\Core\View;

if (!function_exists('e')) {
    /**
     * Escapa valores para exibicao segura em HTML (anti-XSS).
     */
    function e(mixed $value): string
    {
        return View::escape($value);
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        return Csrf::token();
    }
}

if (!function_exists('csrf_field')) {
    /**
     * Campo hidden com o token CSRF para formularios.
     */
    function csrf_field(): string
    {
        return Csrf::field();
    }
}

if (!function_exists('old')) {
    /**
     * Valor antigo do formulario (reenvio apos erro de validacao).
     */
    function old(string $key, mixed $default = ''): mixed
    {
        $old = \LibraryManager\Core\Session::pullFlash('old');

        if (!is_array($old)) {
            return $default;
        }

        return $old[$key] ?? $default;
    }
}
