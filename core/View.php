<?php

declare(strict_types=1);

namespace LibraryManager\Core;

use RuntimeException;
use Throwable;

/**
 * Renderizacao de views (templates PHP) com layout e partes.
 */
final class View
{
    private function __construct()
    {
    }

    /**
     * Renderiza o template dentro do layout principal.
     *
     * @param array<string, mixed> $data
     */
    public static function render(string $template, array $data = [], ?string $layout = 'layouts/main'): void
    {
        $content = self::partial($template, $data);

        if ($layout === null) {
            echo $content;

            return;
        }

        echo self::partial($layout, array_merge($data, ['content' => $content]));
    }

    /**
     * Renderiza apenas o template (sem layout) e retorna o HTML.
     *
     * @param array<string, mixed> $data
     */
    public static function partial(string $template, array $data = []): string
    {
        $file = BASE_PATH . '/app/Views/' . $template . '.php';

        if (!is_file($file)) {
            throw new RuntimeException("View nao encontrada: {$template}");
        }

        extract($data, EXTR_SKIP);

        ob_start();

        try {
            require $file;
        } catch (Throwable $exception) {
            ob_end_clean();

            throw $exception;
        }

        return (string) ob_get_clean();
    }

    /**
     * Renderiza uma pagina de erro com o layout principal.
     */
    public static function error(int $code, string $message, ?string $details = null): void
    {
        http_response_code($code);

        $debug = (bool) Config::get('app.debug', false);

        try {
            self::render('errors/error', [
                'pageTitle' => "Erro {$code}",
                'errorCode' => $code,
                'errorMessage' => $message,
                'errorDetails' => $debug ? $details : null,
            ]);
        } catch (Throwable) {
            // Fallback caso o layout nao possa ser carregado.
            echo sprintf(
                '<!DOCTYPE html><html lang="pt-BR"><head><meta charset="UTF-8"><title>Erro %d</title></head>'
                . '<body style="font-family: sans-serif; padding: 40px;"><h1>Erro %d</h1><p>%s</p></body></html>',
                $code,
                $code,
                htmlspecialchars($message, ENT_QUOTES, 'UTF-8')
            );
        }
    }

    /**
     * Escapa valores exibidos nas views (protecao contra XSS).
     */
    public static function escape(mixed $value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
