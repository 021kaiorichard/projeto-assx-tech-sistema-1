<?php

declare(strict_types=1);

namespace LibraryManager\Controllers;

use LibraryManager\Core\Request;
use LibraryManager\Core\Session;
use LibraryManager\Models\Copy;
use LibraryManager\Models\Loan;
use LibraryManager\Models\ReturnRecord;

/**
 * Devolucoes de emprestimos.
 */
final class ReturnsController extends Controller
{
    public function index(Request $request): void
    {
        $search = trim((string) $request->input('q', ''));

        $this->view('returns/index', [
            'pageTitle' => 'Devoluções',
            'returns' => (new ReturnRecord())->all($search !== '' ? $search : null),
            'search' => $search,
            'flashSuccess' => Session::pullFlash('success'),
            'flashError' => Session::pullFlash('error'),
        ]);
    }

    public function create(Request $request, string $loanId): void
    {
        $loanModel = new Loan();
        $loan = $loanModel->find((int) $loanId);

        if ($loan === null) {
            $this->abort(404, 'Empréstimo não encontrado.');
        }

        if ((string) $loan['status'] === 'returned') {
            $this->redirectWith('/emprestimos', 'error', 'Este empréstimo já foi devolvido.');

            return;
        }

        $this->view('returns/form', [
            'pageTitle' => 'Registrar devolução',
            'loan' => $loan,
            'errors' => Session::pullFlash('errors', []),
            'old' => Session::pullFlash('old', []),
        ]);
    }

    public function store(Request $request, string $loanId): void
    {
        $loanModel = new Loan();
        $loan = $loanModel->find((int) $loanId);

        if ($loan === null) {
            $this->abort(404, 'Empréstimo não encontrado.');
        }

        if ((string) $loan['status'] === 'returned') {
            $this->redirectWith('/emprestimos', 'error', 'Este empréstimo já foi devolvido.');

            return;
        }

        $data = $this->extract($request);
        $errors = $this->validate($data);

        if ($errors !== []) {
            Session::flash('old', $data);
            $this->redirectWith("/devolucoes/{$loanId}/registrar", 'errors', $errors);

            return;
        }

        // Marca o emprestimo como devolvido
        $loanModel->markReturned((int) $loanId, $data['returned_at']);

        // Libera o exemplar
        (new Copy())->setStatus((int) $loan['copy_id'], 'available');

        // Registra a devolucao
        $returnData = [
            'loan_id' => (int) $loanId,
            'user_id' => (int) Session::get('user_id'),
            'returned_at' => $data['returned_at'],
            'copy_condition' => $data['copy_condition'],
            'observations' => $data['observations'],
        ];
        (new ReturnRecord())->create($returnData);

        $this->redirectWith('/emprestimos', 'success', 'Devolução registrada com sucesso.');
    }

    public function destroy(Request $request, string $id): void
    {
        $returnModel = new ReturnRecord();

        if ($returnModel->find((int) $id) === null) {
            $this->abort(404, 'Devolução não encontrada.');
        }

        try {
            $returnModel->delete((int) $id);
        } catch (\Throwable) {
            $this->redirectWith('/devolucoes', 'error', 'Não foi possível excluir este registro de devolução.');

            return;
        }

        $this->redirectWith('/devolucoes', 'success', 'Registro de devolução excluído com sucesso.');
    }

    /**
     * @return array<string, mixed>
     */
    private function extract(Request $request): array
    {
        return [
            'returned_at' => trim((string) $request->input('returned_at', '')),
            'copy_condition' => (string) $request->input('copy_condition', 'good'),
            'observations' => $this->nullable($request->input('observations')),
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

        if ($data['returned_at'] === '') {
            $errors['returned_at'] = 'Informe a data da devolução.';
        } elseif (strtotime($data['returned_at']) === false) {
            $errors['returned_at'] = 'Data de devolução inválida.';
        }

        if (!in_array($data['copy_condition'], ['good', 'fair', 'damaged'], true)) {
            $errors['copy_condition'] = 'Informe o estado do exemplar.';
        }

        if ($data['observations'] !== null && mb_strlen((string) $data['observations']) > 255) {
            $errors['observations'] = 'As observações devem ter no máximo 255 caracteres.';
        }

        return $errors;
    }
}
