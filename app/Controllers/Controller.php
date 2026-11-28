<?php

declare(strict_types=1);

namespace LibraryManager\Controllers;

use LibraryManager\Core\Session;
use LibraryManager\Core\View;

/**
 * Classe base dos controllers.
 */
abstract class Controller
{
    /**
     * Renderiza uma view com o layout principal.
     *
     * @param array<string, mixed> $data
     */
    protected function view(string $template, array $data = [], ?string $layout = 'layouts/main'): void
    {
        View::render($template, $data, $layout);
    }

    /**
     * Redireciona para outra rota e encerra a execucao.
     */
    protected function redirect(string $path): never
    {
        header('Location: ' . $path);
        exit;
    }

    /**
     * Renderiza uma pagina de erro e encerra a execucao.
     */
    protected function abort(int $code, string $message = ''): never
    {
        $defaults = [
            403 => 'Acesso negado.',
            404 => 'A pagina solicitada nao foi encontrada.',
            405 => 'Metodo nao permitido para este recurso.',
        ];

        View::error($code, $message !== '' ? $message : ($defaults[$code] ?? 'Erro.'));

        exit;
    }

    /**
     * Registra uma mensagem exibida apos o proximo redirect.
     */
    protected function flashSuccess(string $message): void
    {
        Session::flash('success', $message);
    }

    /**
     * Registra uma mensagem de erro exibida apos o proximo redirect.
     */
    protected function flashError(string $message): void
    {
        Session::flash('error', $message);
    }

    /**
     * Redireciona preservando as mensagens flash (string ou array de erros).
     */
    protected function redirectWith(string $path, string $type, string|array $message): never
    {
        Session::flash($type, $message);

        $this->redirect($path);
    }
}
