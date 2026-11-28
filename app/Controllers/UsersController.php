<?php

declare(strict_types=1);

namespace LibraryManager\Controllers;

use LibraryManager\Core\Request;
use LibraryManager\Core\Session;
use LibraryManager\Models\Role;
use LibraryManager\Models\User;

/**
 * CRUD de usuarios do sistema (area administrativa).
 */
final class UsersController extends Controller
{
    public function index(Request $request): void
    {
        $search = trim((string) $request->input('q', ''));

        $this->view('users/index', [
            'pageTitle' => 'Usuários',
            'users' => (new User())->all($search !== '' ? $search : null),
            'search' => $search,
            'flashSuccess' => Session::pullFlash('success'),
            'flashError' => Session::pullFlash('error'),
        ]);
    }

    public function create(Request $request): void
    {
        $this->view('users/form', [
            'pageTitle' => 'Novo usuário',
            'user' => null,
            'roles' => (new Role())->all(),
            'errors' => Session::pullFlash('errors', []),
            'old' => Session::pullFlash('old', []),
        ]);
    }

    public function store(Request $request): void
    {
        $data = $this->extract($request);
        $errors = $this->validate($data, null);

        if ($errors !== []) {
            Session::flash('old', $data);
            $this->redirectWith('/admin/users/create', 'errors', $errors);

            return;
        }

        (new User())->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => (string) $data['password'],
            'role_id' => (int) $data['role_id'],
            'is_active' => $data['is_active'],
        ]);

        $this->redirectWith('/admin/users', 'success', 'Usuário criado com sucesso.');
    }

    public function edit(Request $request, string $id): void
    {
        $user = (new User())->find((int) $id);

        if ($user === null) {
            $this->abort(404, 'Usuário não encontrado.');
        }

        $this->view('users/form', [
            'pageTitle' => 'Editar usuário',
            'user' => $user,
            'roles' => (new Role())->all(),
            'errors' => Session::pullFlash('errors', []),
            'old' => Session::pullFlash('old', []),
        ]);
    }

    public function update(Request $request, string $id): void
    {
        $userModel = new User();
        $user = $userModel->find((int) $id);

        if ($user === null) {
            $this->abort(404, 'Usuário não encontrado.');
        }

        $data = $this->extract($request);
        $errors = $this->validate($data, (int) $id);

        if ($errors !== []) {
            Session::flash('old', $data);
            $this->redirectWith("/admin/users/{$id}/edit", 'errors', $errors);

            return;
        }

        $userModel->update((int) $id, [
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => (string) ($data['password'] ?? ''),
            'role_id' => (int) $data['role_id'],
            'is_active' => $data['is_active'],
        ]);

        // Se o proprio usuario logado foi alterado, atualiza a sessao.
        if ((int) $id === (int) Session::get('user_id')) {
            Session::set('user_name', $data['name']);
            Session::set('user_email', $data['email']);
            Session::set('user_role', (string) ($userModel->find((int) $id)['role_name'] ?? Session::get('user_role')));
        }

        $this->redirectWith('/admin/users', 'success', 'Usuário atualizado com sucesso.');
    }

    public function destroy(Request $request, string $id): void
    {
        $userModel = new User();
        $user = $userModel->find((int) $id);

        if ($user === null) {
            $this->abort(404, 'Usuário não encontrado.');
        }

        if ((int) $id === (int) Session::get('user_id')) {
            $this->redirectWith('/admin/users', 'error', 'Você não pode excluir o próprio usuário.');

            return;
        }

        $admins = $userModel->countAdmins();

        if ((string) $user['role_name'] === 'admin' && $admins <= 1) {
            $this->redirectWith('/admin/users', 'error', 'Não é possível excluir o último administrador ativo.');

            return;
        }

        try {
            $userModel->delete((int) $id);
        } catch (\Throwable) {
            $this->redirectWith('/admin/users', 'error', 'Não foi possível excluir: o usuário possui vínculos (empréstimos/devoluções).');

            return;
        }

        $this->redirectWith('/admin/users', 'success', 'Usuário excluído com sucesso.');
    }

    /**
     * @return array{name: string, email: string, password: string, role_id: string, is_active: bool}
     */
    private function extract(Request $request): array
    {
        return [
            'name' => trim((string) $request->input('name', '')),
            'email' => strtolower(trim((string) $request->input('email', ''))),
            'password' => (string) $request->input('password', ''),
            'role_id' => (string) $request->input('role_id', ''),
            'is_active' => $request->input('is_active') !== null,
        ];
    }

    /**
     * @param array{name: string, email: string, password: string, role_id: string, is_active: bool} $data
     * @return array<string, string>
     */
    private function validate(array $data, ?int $ignoreId): array
    {
        $errors = [];
        $roleModel = new Role();
        $userModel = new User();

        if (mb_strlen($data['name']) < 2) {
            $errors['name'] = 'Informe o nome (mínimo 2 caracteres).';
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Informe um e-mail válido.';
        } elseif ($userModel->emailTaken($data['email'], $ignoreId)) {
            $errors['email'] = 'Este e-mail já está em uso.';
        }

        if ($ignoreId === null) {
            if (strlen($data['password']) < 8) {
                $errors['password'] = 'A senha deve ter no mínimo 8 caracteres.';
            }
        } elseif ($data['password'] !== '' && strlen($data['password']) < 8) {
            $errors['password'] = 'A senha deve ter no mínimo 8 caracteres.';
        }

        $roleId = (int) $data['role_id'];

        if ($roleId <= 0 || $roleModel->find($roleId) === null) {
            $errors['role_id'] = 'Selecione um perfil válido.';
        }

        return $errors;
    }
}
