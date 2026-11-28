<?php

declare(strict_types=1);

namespace LibraryManager\Controllers;

use LibraryManager\Core\Request;
use LibraryManager\Core\Session;
use LibraryManager\Models\Reader;

/**
 * CRUD de leitores.
 */
final class ReadersController extends Controller
{
    public function index(Request $request): void
    {
        $search = trim((string) $request->input('q', ''));
        $status = (string) $request->input('status', '');

        if (!in_array($status, ['active', 'inactive'], true)) {
            $status = '';
        }

        $this->view('readers/index', [
            'pageTitle' => 'Leitores',
            'readers' => (new Reader())->all($search !== '' ? $search : null, $status),
            'search' => $search,
            'statusFilter' => $status,
            'flashSuccess' => Session::pullFlash('success'),
            'flashError' => Session::pullFlash('error'),
        ]);
    }

    public function create(Request $request): void
    {
        $this->view('readers/form', [
            'pageTitle' => 'Novo leitor',
            'reader' => null,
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
            $this->redirectWith('/leitores/create', 'errors', $errors);

            return;
        }

        (new Reader())->create($data);

        $this->redirectWith('/leitores', 'success', 'Leitor cadastrado com sucesso.');
    }

    public function edit(Request $request, string $id): void
    {
        $reader = (new Reader())->find((int) $id);

        if ($reader === null) {
            $this->abort(404, 'Leitor não encontrado.');
        }

        $this->view('readers/form', [
            'pageTitle' => 'Editar leitor',
            'reader' => $reader,
            'errors' => Session::pullFlash('errors', []),
            'old' => Session::pullFlash('old', []),
        ]);
    }

    public function update(Request $request, string $id): void
    {
        $readerModel = new Reader();

        if ($readerModel->find((int) $id) === null) {
            $this->abort(404, 'Leitor não encontrado.');
        }

        $data = $this->extract($request);
        $errors = $this->validate($data, (int) $id);

        if ($errors !== []) {
            Session::flash('old', $data);
            $this->redirectWith("/leitores/{$id}/edit", 'errors', $errors);

            return;
        }

        $readerModel->update((int) $id, $data);

        $this->redirectWith('/leitores', 'success', 'Leitor atualizado com sucesso.');
    }

    public function destroy(Request $request, string $id): void
    {
        $readerModel = new Reader();

        if ($readerModel->find((int) $id) === null) {
            $this->abort(404, 'Leitor não encontrado.');
        }

        try {
            $readerModel->delete((int) $id);
        } catch (\Throwable) {
            $this->redirectWith('/leitores', 'error', 'Não foi possível excluir: o leitor possui empréstimos registrados.');

            return;
        }

        $this->redirectWith('/leitores', 'success', 'Leitor excluído com sucesso.');
    }

    /**
     * @return array<string, mixed>
     */
    private function extract(Request $request): array
    {
        // Checkbox: envia "active" apenas quando marcado.
        $status = $request->input('status') === 'active' ? 'active' : 'inactive';

        return [
            'name' => trim((string) $request->input('name', '')),
            'email' => $this->nullable($request->input('email')),
            'phone' => $this->nullable($request->input('phone')),
            'document' => $this->nullable($request->input('document')),
            'address' => $this->nullable($request->input('address')),
            'status' => $status,
        ];
    }

    private function nullable(mixed $value): ?string
    {
        $trimmed = trim((string) ($value ?? ''));

        return $trimmed !== '' ? $trimmed : null;
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, string>
     */
    private function validate(array $data, ?int $ignoreId): array
    {
        $errors = [];
        $readerModel = new Reader();

        if (mb_strlen((string) $data['name']) < 2) {
            $errors['name'] = 'Informe o nome do leitor (mínimo 2 caracteres).';
        } elseif (mb_strlen((string) $data['name']) > 120) {
            $errors['name'] = 'O nome deve ter no máximo 120 caracteres.';
        }

        if ($data['email'] !== null) {
            if (!filter_var((string) $data['email'], FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = 'Informe um e-mail válido.';
            } elseif ($readerModel->emailTaken((string) $data['email'], $ignoreId)) {
                $errors['email'] = 'Já existe um leitor com este e-mail.';
            }
        }

        if ($data['document'] !== null) {
            if (mb_strlen((string) $data['document']) > 30) {
                $errors['document'] = 'O documento deve ter no máximo 30 caracteres.';
            } elseif ($readerModel->documentTaken((string) $data['document'], $ignoreId)) {
                $errors['document'] = 'Já existe um leitor com este documento.';
            }
        }

        if ($data['phone'] !== null && mb_strlen((string) $data['phone']) > 30) {
            $errors['phone'] = 'O telefone deve ter no máximo 30 caracteres.';
        }

        if ($data['address'] !== null && mb_strlen((string) $data['address']) > 255) {
            $errors['address'] = 'O endereço deve ter no máximo 255 caracteres.';
        }

        return $errors;
    }
}
