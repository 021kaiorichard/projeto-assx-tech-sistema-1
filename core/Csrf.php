<?php

declare(strict_types=1);

namespace LibraryManager\Core;

/**
 * Protecao contra CSRF (Cross-Site Request Forgery) baseada em token
 * armazenado na sessao.
 */
final class Csrf
{
    private const SESSION_KEY = '_csrf_token';

    private function __construct()
    {
    }

    public static function token(): string
    {
        $token = Session::get(self::SESSION_KEY);

        if (!is_string($token) || $token === '') {
            $token = bin2hex(random_bytes(32));
            Session::set(self::SESSION_KEY, $token);
        }

        return $token;
    }

    /**
     * Campo hidden para uso nos formularios: <?= csrf_field() ?>
     */
    public static function field(): string
    {
        return sprintf(
            '<input type="hidden" name="_token" value="%s">',
            htmlspecialchars(self::token(), ENT_QUOTES, 'UTF-8')
        );
    }

    public static function verify(?string $token): bool
    {
        $expected = Session::get(self::SESSION_KEY);

        return is_string($expected)
            && $expected !== ''
            && is_string($token)
            && hash_equals($expected, $token);
    }

    /**
     * Gera um novo token (apos login/logout ou reenvio de formulario).
     */
    public static function refresh(): string
    {
        $token = bin2hex(random_bytes(32));
        Session::set(self::SESSION_KEY, $token);

        return $token;
    }
}
