<?php

declare(strict_types=1);

namespace LibraryManager\Core;

/**
 * Gerenciamento de sessoes com configuracoes seguras.
 */
final class Session
{
    private const REGENERATE_AFTER_SECONDS = 1800;

    private function __construct()
    {
    }

    public static function start(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        $isProduction = Config::get('app.env', 'production') === 'production';

        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        ini_set('session.cookie_httponly', '1');

        session_name((string) Config::get('session.name', 'librarymanager_session'));

        $forwardedProto = strtolower(trim(explode(
            ',',
            (string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')
        )[0]));
        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || $forwardedProto === 'https';

        session_set_cookie_params([
            'lifetime' => (int) Config::get('session.lifetime', 7200),
            'path' => '/',
            'httponly' => true,
            'samesite' => (string) Config::get('session.same_site', 'Lax'),
            'secure' => $isProduction && $isHttps,
        ]);

        session_start();

        self::rotateWhenStale();
    }

    /**
     * Renova o ID da sessao periodicamente para reduzir o risco de fixation.
     */
    private static function rotateWhenStale(): void
    {
        if (empty($_SESSION['_session_created'])) {
            $_SESSION['_session_created'] = time();

            return;
        }

        if (time() - (int) $_SESSION['_session_created'] >= self::REGENERATE_AFTER_SECONDS) {
            session_regenerate_id(true);
            $_SESSION['_session_created'] = time();
        }
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return $_SESSION[$key] ?? $default;
    }

    public static function set(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    public static function forget(string $key): void
    {
        unset($_SESSION[$key]);
    }

    /**
     * Armazena uma mensagem temporaria (exibida apos redirect).
     */
    public static function flash(string $key, mixed $value): void
    {
        $_SESSION['_flash'][$key] = $value;
    }

    /**
     * Le e remove uma mensagem temporaria.
     */
    public static function pullFlash(string $key, mixed $default = null): mixed
    {
        $value = $_SESSION['_flash'][$key] ?? $default;

        unset($_SESSION['_flash'][$key]);

        return $value;
    }

    public static function destroy(): void
    {
        $_SESSION = [];

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
    }
}
