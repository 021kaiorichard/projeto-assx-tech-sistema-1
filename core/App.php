<?php

declare(strict_types=1);

namespace LibraryManager\Core;

use ErrorException;
use Throwable;

/**
 * Inicializacao da aplicacao: ambiente, tratamento de erros,
 * seguranca, sessao e despacho das rotas.
 */
final class App
{
    private static bool $booted = false;

    private function __construct()
    {
    }

    /**
     * Ponto de entrada unico da aplicacao web.
     */
    public static function run(): void
    {
        self::boot();

        $router = new Router();
        $routesFile = BASE_PATH . '/routes/web.php';

        if (is_file($routesFile)) {
            $loader = require $routesFile;

            if (is_callable($loader)) {
                $loader($router);
            }
        }

        $router->dispatch(Request::fromGlobals());
    }

    public static function boot(): void
    {
        if (self::$booted) {
            return;
        }

        self::$booted = true;

        if (!defined('BASE_PATH')) {
            define('BASE_PATH', dirname(__DIR__));
        }

        Env::load(BASE_PATH . '/.env');

        date_default_timezone_set((string) Config::get('app.timezone', 'UTC'));

        self::configureErrorHandling();
        self::sendSecurityHeaders();

        Session::start();
    }

    private static function configureErrorHandling(): void
    {
        $debug = (bool) Config::get('app.debug', false);

        ini_set('display_errors', $debug ? '1' : '0');
        ini_set('log_errors', '1');
        ini_set('error_log', BASE_PATH . '/storage/logs/app.log');

        set_error_handler(
            static function (int $severity, string $message, string $file = '', int $line = 0): bool {
                if (!(error_reporting() & $severity)) {
                    return false;
                }

                throw new ErrorException($message, 0, $severity, $file, $line);
            }
        );

        set_exception_handler(static function (Throwable $exception): void {
            error_log(sprintf(
                '[%s] %s in %s:%d',
                date('Y-m-d H:i:s'),
                $exception->getMessage(),
                $exception->getFile(),
                $exception->getLine()
            ));

            if (PHP_SAPI === 'cli') {
                echo $exception->getMessage() . PHP_EOL;

                return;
            }

            $details = sprintf(
                '%s: %s em %s:%d',
                $exception::class,
                $exception->getMessage(),
                $exception->getFile(),
                $exception->getLine()
            );

            View::error(500, 'Erro interno do servidor. Tente novamente em instantes.', $details);
        });

        register_shutdown_function(static function (): void {
            $error = error_get_last();

            if ($error === null || !in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) {
                return;
            }

            if (PHP_SAPI === 'cli') {
                return;
            }

            http_response_code(500);

            echo '<!DOCTYPE html><html lang="pt-BR"><head><meta charset="UTF-8"><title>Erro 500</title></head>'
                . '<body style="font-family: sans-serif; padding: 40px;">'
                . '<h1>Erro 500</h1><p>Ocorreu um erro fatal no servidor.</p></body></html>';
        });
    }

    private static function sendSecurityHeaders(): void
    {
        if (PHP_SAPI === 'cli') {
            return;
        }

        header_remove('X-Powered-By');
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('Referrer-Policy: strict-origin-when-cross-origin');
    }
}
