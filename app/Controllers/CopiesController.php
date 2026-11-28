<?php

declare(strict_types=1);

namespace LibraryManager\Controllers;

use LibraryManager\Core\Request;
use LibraryManager\Core\Session;
use LibraryManager\Models\Book;
use LibraryManager\Models\Copy;

/**
 * CRUD de exemplares fisicos.
 */
final class CopiesController extends Controller
{
    /** @var list<string> */
    private const STATUSES = ['available', 'loaned', 'lost', 'retired'];

    public function index(Request $request): void
    {
        $search = trim((string) $request->input('q', ''));
        $status = (string) $request->input('status', '');

        if (!in_array($status, self::STATUSES, true)) {
            $status = '';
        }

        $this->view('copies/index', [
            'pageTitle' => 'Exemplares',
            'copies' => (new Copy())->all($search !== '' ? $search : null, $status),
            'search' => $search,
            'statusFilter' => $status,
            'statusCounts' => (new Copy())->countByStatus(),
            'flashSuccess' => Session::pullFlash('success'),
            'flashError' => Session::pullFlash('error'),
        ]);
    }

    public function create(Request $request): void
    {
        $this->view('copies/form', [
            'pageTitle' => 'Novo exemplar',
            'copy' => null,
            'books' => (new Book())->all(),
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
            $this->redirectWith('/exemplares/create', 'errors', $errors);

            return;
        }

        (new Copy())->create($data);

        $this->redirectWith('/exemplares', 'success', 'Exemplar cadastrado com sucesso.');
    }

    public function edit(Request $request, string $id): void
    {
        $copy = (new Copy())->find((int) $id);

        if ($copy === null) {
            $this->abort(404, 'Exemplar não encontrado.');
        }

        $this->view('copies/form', [
            'pageTitle' => 'Editar exemplar',
            'copy' => $copy,
            'books' => (new Book())->all(),
            'errors' => Session::pullFlash('errors', []),
            'old' => Session::pullFlash('old', []),
        ]);
    }

    public function update(Request $request, string $id): void
    {
        $copyModel = new Copy();
        $copy = $copyModel->find((int) $id);

        if ($copy === null) {
            $this->abort(404, 'Exemplar não encontrado.');
        }

        $data = $this->extract($request);
        $errors = $this->validate($data, (int) $id);

        if ($errors !== []) {
            Session::flash('old', $data);
            $this->redirectWith("/exemplares/{$id}/edit", 'errors', $errors);

            return;
        }

        // Exemplar emprestimo nao pode voltar direto para "available" sem devolucao.
        if ((string) $copy['status'] === 'loaned'
            && $data['status'] !== 'loaned'
            && $copyModel->hasActiveLoan((int) $id)
        ) {
            $this->redirectWith(
                '/exemplares',
                'error',
                'Este exemplar está emprestado. Registre a devolução antes de alterar o status.'
            );

            return;
        }

        $copyModel->update((int) $id, $data);

        $this->redirectWith('/exemplares', 'success', 'Exemplar atualizado com sucesso.');
    }

    public function destroy(Request $request, string $id): void
    {
        $copyModel = new Copy();

        if ($copyModel->find((int) $id) === null) {
            $this->abort(404, 'Exemplar não encontrado.');
        }

        try {
            $copyModel->delete((int) $id);
        } catch (\Throwable) {
            $this->redirectWith('/exemplares', 'error', 'Não foi possível excluir: o exemplar possui histórico de empréstimos.');

            return;
        }

        $this->redirectWith('/exemplares', 'success', 'Exemplar excluído com sucesso.');
    }

    /**
     * @return array<string, mixed>
     */
    private function extract(Request $request): array
    {
        $bookId = (string) $request->input('book_id', '');
        $acquiredAt = trim((string) $request->input('acquired_at', ''));
        $status = (string) $request->input('status', 'available');
        $notes = trim((string) $request->input('notes', ''));

        if (!in_array($status, self::STATUSES, true)) {
            $status = 'available';
        }

        return [
            'book_id' => $bookId !== '' ? (int) $bookId : 0,
            'inventory_code' => trim((string) $request->input('inventory_code', '')),
            'status' => $status,
            'acquired_at' => $acquiredAt !== '' ? $acquiredAt : null,
            'notes' => $notes !== '' ? $notes : null,
        ];
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, string>
     */
    private function validate(array $data, ?int $ignoreId): array
    {
        $errors = [];
        $copyModel = new Copy();

        if ($data['book_id'] <= 0 || (new Book())->find((int) $data['book_id']) === null) {
            $errors['book_id'] = 'Selecione o livro do exemplar.';
        }

        $code = (string) $data['inventory_code'];

        if ($code === '') {
            $errors['inventory_code'] = 'Informe o código de inventário.';
        } elseif (mb_strlen($code) > 50) {
            $errors['inventory_code'] = 'O código deve ter no máximo 50 caracteres.';
        } elseif ($copyModel->codeTaken($code, $ignoreId)) {
            $errors['inventory_code'] = 'Já existe um exemplar com este código.';
        }

        if ($data['acquired_at'] !== null) {
            $timestamp = strtotime((string) $data['acquired_at']);

            if ($timestamp === false) {
                $errors['acquired_at'] = 'Informe uma data válida.';
            } elseif ($timestamp > time() + 86400) {
                $errors['acquired_at'] = 'A data de aquisição não pode ser futura.';
            }
        }

        if ($data['notes'] !== null && mb_strlen((string) $data['notes']) > 255) {
            $errors['notes'] = 'As observações devem ter no máximo 255 caracteres.';
        }

        return $errors;
    }
}
