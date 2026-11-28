<?php

declare(strict_types=1);

namespace LibraryManager\Controllers;

use LibraryManager\Core\Request;
use LibraryManager\Core\Session;
use LibraryManager\Models\Publisher;

/**
 * CRUD de editoras.
 */
final class PublishersController extends Controller
{
    public function index(Request $request): void
    {
        $search = trim((string) $request->input('q', ''));

        $this->view('publishers/index', [
            'pageTitle' => 'Editoras',
            'publishers' => (new Publisher())->all($search !== '' ? $search : null),
            'search' => $search,
            'flashSuccess' => Session::pullFlash('success'),
            'flashError' => Session::pullFlash('error'),
        ]);
    }

    public function create(Request $request): void
    {
        $this->view('publishers/form', [
            'pageTitle' => 'Nova editora',
            'publisher' => null,
            'errors' => Session::pullFlash('errors', []),
            'old' => Session::pullFlash('old', []),
        ]);
    }

    public function store(Request $request): void
    {
        [$name, $website] = $this->extract($request);
        $errors = $this->validate($name, $website);

        if ($errors !== []) {
            Session::flash('old', ['name' => $name, 'website' => $website ?? '']);
            $this->redirectWith('/editoras/create', 'errors', $errors);

            return;
        }

        (new Publisher())->create($name, $website);

        $this->redirectWith('/editoras', 'success', 'Editora criada com sucesso.');
    }

    public function edit(Request $request, string $id): void
    {
        $publisher = (new Publisher())->find((int) $id);

        if ($publisher === null) {
            $this->abort(404, 'Editora não encontrada.');
        }

        $this->view('publishers/form', [
            'pageTitle' => 'Editar editora',
            'publisher' => $publisher,
            'errors' => Session::pullFlash('errors', []),
            'old' => Session::pullFlash('old', []),
        ]);
    }

    public function update(Request $request, string $id): void
    {
        $publisherModel = new Publisher();

        if ($publisherModel->find((int) $id) === null) {
            $this->abort(404, 'Editora não encontrada.');
        }

        [$name, $website] = $this->extract($request);
        $errors = $this->validate($name, $website);

        if ($errors !== []) {
            Session::flash('old', ['name' => $name, 'website' => $website ?? '']);
            $this->redirectWith("/editoras/{$id}/edit", 'errors', $errors);

            return;
        }

        $publisherModel->update((int) $id, $name, $website);

        $this->redirectWith('/editoras', 'success', 'Editora atualizada com sucesso.');
    }

    public function destroy(Request $request, string $id): void
    {
        $publisherModel = new Publisher();

        if ($publisherModel->find((int) $id) === null) {
            $this->abort(404, 'Editora não encontrada.');
        }

        try {
            $publisherModel->delete((int) $id);
        } catch (\Throwable) {
            $this->redirectWith('/editoras', 'error', 'Não foi possível excluir: existem livros vinculados a esta editora.');

            return;
        }

        $this->redirectWith('/editoras', 'success', 'Editora excluída com sucesso.');
    }

    /**
     * @return array{0: string, 1: string|null}
     */
    private function extract(Request $request): array
    {
        $name = trim((string) $request->input('name', ''));
        $website = trim((string) $request->input('website', ''));

        return [$name, $website !== '' ? $website : null];
    }

    /**
     * @return array<string, string>
     */
    private function validate(string $name, ?string $website): array
    {
        $errors = [];

        if (mb_strlen($name) < 2) {
            $errors['name'] = 'Informe o nome da editora (mínimo 2 caracteres).';
        } elseif (mb_strlen($name) > 150) {
            $errors['name'] = 'O nome deve ter no máximo 150 caracteres.';
        }

        if ($website !== null) {
            if (mb_strlen($website) > 255) {
                $errors['website'] = 'O site deve ter no máximo 255 caracteres.';
            } elseif (!filter_var($website, FILTER_VALIDATE_URL)) {
                $errors['website'] = 'Informe uma URL válida (ex: https://www.editora.com.br).';
            }
        }

        return $errors;
    }
}
