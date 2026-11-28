<?php

declare(strict_types=1);

namespace LibraryManager\Controllers;

use LibraryManager\Core\Request;
use LibraryManager\Core\Session;
use LibraryManager\Models\Copy;
use LibraryManager\Models\Loan;
use LibraryManager\Models\Reader;

/**
 * Emprestimos de exemplares.
 */
final class LoansController extends Controller
{
    public function index(Request $request): void
    {
        $search = trim((string) $request->input('q', ''));
        $status = (string) $request->input('status', '');

        if (!in_array($status, ['active', 'returned'], true)) {
            $status = '';
        }

        $this->view('loans/index', [
            'pageTitle' => 'Empréstimos',
            'loans' => (new Loan())->all($search !== '' ? $search : null, $status),
            'search' => $search,
            'statusFilter' => $status,
            'flashSuccess' => Session::pullFlash('success'),
            'flashError' => Session::pullFlash('error'),
        ]);
    }

    public function create(Request $request): void
    {
        $readers = (new Reader())->all(null, 'active');
        $copies = (new Copy())->all(null, 'available');

        $this->view('loans/form', [
            'pageTitle' => 'Novo empréstimo',
            'loan' => null,
            'readers' => $readers,
            'copies' => $copies,
            'errors' => Session::pullFlash('errors', []),
            'old' => Session::pullFlash('old', []),
        ]);
    }

    public function store(Request $request): void
    {
        $data = $this->extract($request);
        $data['user_id'] = (int) Session::get('user_id');
        $errors = $this->validate($data);

        if ($errors !== []) {
            Session::flash('old', $data);
            $this->redirectWith('/emprestimos/create', 'errors', $errors);

            return;
        }

        $loanModel = new Loan();

        // Revalidacoes de negocio no momento da criacao
        if ($loanModel->copyHasActiveLoan((int) $data['copy_id'])) {
            $this->redirectWith('/emprestimos/create', 'error', 'Este exemplar já está emprestado.');

            return;
        }

        if ($loanModel->readerHasActiveLoan((int) $data['reader_id'])) {
            $this->redirectWith('/emprestimos/create', 'error', 'Este leitor já possui um empréstimo ativo.');

            return;
        }

        $loanId = $loanModel->create($data);

        // Marca o exemplar como emprestado
        (new Copy())->setStatus((int) $data['copy_id'], 'loaned');

        $this->redirectWith('/emprestimos', 'success', 'Empréstimo registrado com sucesso.');
    }

    public function show(Request $request, string $id): void
    {
        $loan = (new Loan())->find((int) $id);

        if ($loan === null) {
            $this->abort(404, 'Empréstimo não encontrado.');
        }

        $this->view('loans/show', [
            'pageTitle' => 'Empréstimo #' . $id,
            'loan' => $loan,
            'flashSuccess' => Session::pullFlash('success'),
            'flashError' => Session::pullFlash('error'),
        ]);
    }

    public function destroy(Request $request, string $id): void
    {
        $loanModel = new Loan();
        $loan = $loanModel->find((int) $id);

        if ($loan === null) {
            $this->abort(404, 'Empréstimo não encontrado.');
        }

        // So pode excluir se nao houver devolucao vinculada
        try {
            $loanModel->delete((int) $id);
        } catch (\Throwable) {
            $this->redirectWith('/emprestimos', 'error', 'Não foi possível excluir: há uma devolução vinculada a este empréstimo.');

            return;
        }

        $this->redirectWith('/emprestimos', 'success', 'Empréstimo excluído com sucesso.');
    }

    /**
     * @return array<string, mixed>
     */
    private function extract(Request $request): array
    {
        return [
            'reader_id' => (string) $request->input('reader_id', ''),
            'copy_id' => (string) $request->input('copy_id', ''),
            'loaned_at' => trim((string) $request->input('loaned_at', '')),
            'due_date' => trim((string) $request->input('due_date', '')),
            'notes' => $this->nullable($request->input('notes')),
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
    private function validate(array $data): array
    {
        $errors = [];
        $readerModel = new Reader();
        $copyModel = new Copy();

        $readerId = (int) $data['reader_id'];
        $copyId = (int) $data['copy_id'];

        if ($readerId <= 0 || $readerModel->find($readerId) === null) {
            $errors['reader_id'] = 'Selecione o leitor.';
        }

        if ($copyId <= 0 || $copyModel->find($copyId) === null) {
            $errors['copy_id'] = 'Selecione o exemplar.';
        }

        if ($data['loaned_at'] === '') {
            $errors['loaned_at'] = 'Informe a data do empréstimo.';
        } elseif (strtotime($data['loaned_at']) === false) {
            $errors['loaned_at'] = 'Data de empréstimo inválida.';
        }

        if ($data['due_date'] === '') {
            $errors['due_date'] = 'Informe a data de vencimento.';
        } elseif (strtotime($data['due_date']) === false) {
            $errors['due_date'] = 'Data de vencimento inválida.';
        } elseif ($data['loaned_at'] !== '' && strtotime($data['due_date']) < strtotime($data['loaned_at'])) {
            $errors['due_date'] = 'O vencimento não pode ser anterior à data do empréstimo.';
        }

        if ($data['notes'] !== null && mb_strlen((string) $data['notes']) > 255) {
            $errors['notes'] = 'As observações devem ter no máximo 255 caracteres.';
        }

        return $errors;
    }
}
