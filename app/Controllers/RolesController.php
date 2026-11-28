<?php

declare(strict_types=1);

namespace LibraryManager\Controllers;

use LibraryManager\Core\Request;
use LibraryManager\Core\Session;
use LibraryManager\Models\Role;

/**
 * CRUD de perfis de acesso (roles).
 */
final class RolesController extends Controller
{
    public function index(Request $request): void
    {
        $this->view('roles/index', [
            'pageTitle' => 'Perfis de acesso',
            'roles' => (new Role())->all(),
            'flashSuccess' => Session::pullFlash('success'),
            'flashError' => Session::pullFlash('error'),
        ]);
    }

    public function create(Request $request): void
    {
        $this->view('roles/form', [
            'pageTitle' => 'Novo perfil',
            'role' => null,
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
            $this->redirectWith('/admin/roles/create', 'errors', $errors);

            return;
        }

        (new Role())->create($data);

        $this->redirectWith('/admin/roles', 'success', 'Perfil criado com sucesso.');
    }

    public function edit(Request $request, string $id): void
    {
        $role = (new Role())->find((int) $id);

        if ($role === null) {
            $this->abort(404, 'Perfil não encontrado.');
        }

        $this->view('roles/form', [
            'pageTitle' => 'Editar perfil',
            'role' => $role,
            'errors' => Session::pullFlash('errors', []),
            'old' => Session::pullFlash('old', []),
        ]);
    }

    public function update(Request $request, string $id): void
    {
        $roleModel = new Role();
        $role = $roleModel->find((int) $id);

        if ($role === null) {
            $this->abort(404, 'Perfil não encontrado.');
        }

        $data = $this->extract($request);
        $errors = $this->validate($data, (int) $id);

        if ($errors !== []) {
            Session::flash('old', $data);
            $this->redirectWith("/admin/roles/{$id}/edit", 'errors', $errors);

            return;
        }

        $roleModel->update((int) $id, $data);

        $this->redirectWith('/admin/roles', 'success', 'Perfil atualizado com sucesso.');
    }

    public function destroy(Request $request, string $id): void
    {
        $roleModel = new Role();
        $role = $roleModel->find((int) $id);

        if ($role === null) {
            $this->abort(404, 'Perfil não encontrado.');
        }

        if ((string) $role['name'] === 'admin') {
            $this->redirectWith('/admin/roles', 'error', 'O perfil administrador não pode ser excluído.');

            return;
        }

        if ($roleModel->countUsers((int) $id) > 0) {
            $this->redirectWith('/admin/roles', 'error', 'Há usuários vinculados a este perfil.');

            return;
        }

        $roleModel->delete((int) $id);

        $this->redirectWith('/admin/roles', 'success', 'Perfil excluído com sucesso.');
    }

    /**
     * @return array{name: string, description: string}
     */
    private function extract(Request $request): array
    {
        return [
            'name' => trim((string) $request->input('name', '')),
            'description' => trim((string) $request->input('description', '')),
        ];
    }

    /**
     * @param array{name: string, description: string} $data
     * @return array<string, string>
     */
    private function validate(array $data, ?int $ignoreId): array
    {
        $errors = [];

        if (!preg_match('/^[a-z][a-z0-9_-]{1,49}$/', $data['name'])) {
            $errors['name'] = 'Use apenas letras minúsculas, números, hífen ou sublinhado (2 a 50 caracteres).';
        } elseif ((new Role())->nameTaken($data['name'], $ignoreId)) {
            $errors['name'] = 'Este nome de perfil já existe.';
        }

        if (mb_strlen($data['description']) > 255) {
            $errors['description'] = 'A descrição deve ter no máximo 255 caracteres.';
        }

        return $errors;
    }
}
