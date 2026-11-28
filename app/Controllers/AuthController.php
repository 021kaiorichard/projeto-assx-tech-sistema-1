<?php

declare(strict_types=1);

namespace LibraryManager\Controllers;

use LibraryManager\Core\Config;
use LibraryManager\Core\Csrf;
use LibraryManager\Core\Database;
use LibraryManager\Core\Request;
use LibraryManager\Core\Session;
use LibraryManager\Models\User;

/**
 * Autenticacao: login e logout.
 */
final class AuthController extends Controller
{
    public function showLogin(Request $request): void
    {
        if (Session::get('user_id') !== null) {
            $this->redirect('/');
        }

        $this->view('auth/login', [
            'pageTitle' => 'Entrar',
            'error' => Session::pullFlash('error'),
        ], 'layouts/guest');
    }

    public function login(Request $request): void
    {
        $email = strtolower(trim((string) $request->input('email', '')));
        $password = (string) $request->input('password', '');

        if ($email === '' || $password === '') {
            $this->redirectWith('/login', 'error', 'Informe e-mail e senha.');

            return;
        }

        $user = (new User())->findByEmail($email);

        if ($user === null
            || !password_verify($password, (string) $user['password'])
            || !(bool) $user['is_active']
        ) {
            $this->redirectWith('/login', 'error', 'Credenciais inválidas ou usuário inativo.');

            return;
        }

        // Regenera o ID da sessao (previne fixation) e renova o token CSRF.
        session_regenerate_id(true);
        Csrf::refresh();

        Session::set('user_id', (int) $user['id']);
        Session::set('user_name', (string) $user['name']);
        Session::set('user_email', (string) $user['email']);
        Session::set('user_role', (string) $user['role_name']);
        Session::set('user_role_id', (int) $user['role_id']);

        (new User())->markLogin((int) $user['id']);

        $this->redirect('/');
    }

    public function logout(Request $request): void
    {
        Session::destroy();
        Csrf::refresh();

        $this->redirect('/login');
    }
}
