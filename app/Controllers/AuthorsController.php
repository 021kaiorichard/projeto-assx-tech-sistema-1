<?php

declare(strict_types=1);

namespace LibraryManager\Controllers;

use LibraryManager\Core\Request;
use LibraryManager\Core\Session;
use LibraryManager\Models\Author;

/**
 * CRUD de autores.
 */
final class AuthorsController extends Controller
{
    public function index(Request $request): void
    {
        $search = trim((string) $request->input('q', ''));

        $this->view('authors/index', [
            'pageTitle' => 'Autores',
            'authors' => (new Author())->all($search !== '' ? $search : null),
            'search' => $search,
            'flashSuccess' => Session::pullFlash('success'),
            'flashError' => Session::pullFlash('error'),
        ]);
    }

    public function create(Request $request): void
    {
        $this->view('authors/form', [
            'pageTitle' => 'Novo autor',
            'author' => null,
            'errors' => Session::pullFlash('errors', []),
            'old' => Session::pullFlash('old', []),
        ]);
    }

    public function store(Request $request): void
    {
        [$name, $biography] = $this->extract($request);
        $errors = $this->validate($name, $biography);

        if ($errors !== []) {
            Session::flash('old', ['name' => $name, 'biography' => $biography]);
            $this->redirectWith('/autores/create', 'errors', $errors);

            return;
        }

        (new Author())->create($name, $biography);

        $this->redirectWith('/autores', 'success', 'Autor criado com sucesso.');
    }

    public function edit(Request $request, string $id): void
    {
        $author = (new Author())->find((int) $id);

        if ($author === null) {
            $this->abort(404, 'Autor não encontrado.');
        }

        $this->view('authors/form', [
            'pageTitle' => 'Editar autor',
            'author' => $author,
            'errors' => Session::pullFlash('errors', []),
            'old' => Session::pullFlash('old', []),
        ]);
    }

    public function update(Request $request, string $id): void
    {
        $authorModel = new Author();

        if ($authorModel->find((int) $id) === null) {
            $this->abort(404, 'Autor não encontrado.');
        }

        [$name, $biography] = $this->extract($request);
        $errors = $this->validate($name, $biography);

        if ($errors !== []) {
            Session::flash('old', ['name' => $name, 'biography' => $biography]);
            $this->redirectWith("/autores/{$id}/edit", 'errors', $errors);

            return;
        }

        $authorModel->update((int) $id, $name, $biography);

        $this->redirectWith('/autores', 'success', 'Autor atualizado com sucesso.');
    }

    public function destroy(Request $request, string $id): void
    {
        $authorModel = new Author();

        if ($authorModel->find((int) $id) === null) {
            $this->abort(404, 'Autor não encontrado.');
        }

        $authorModel->delete((int) $id);

        $this->redirectWith('/autores', 'success', 'Autor excluído com sucesso.');
    }

    /**
     * @return array{0: string, 1: string|null}
     */
    private function extract(Request $request): array
    {
        $name = trim((string) $request->input('name', ''));
        $biography = trim((string) $request->input('biography', ''));

        return [$name, $biography !== '' ? $biography : null];
    }

    /**
     * @return array<string, string>
     */
    private function validate(string $name, ?string $biography): array
    {
        $errors = [];

        if (mb_strlen($name) < 2) {
            $errors['name'] = 'Informe o nome do autor (mínimo 2 caracteres).';
        } elseif (mb_strlen($name) > 150) {
            $errors['name'] = 'O nome deve ter no máximo 150 caracteres.';
        }

        if ($biography !== null && mb_strlen($biography) > 10000) {
            $errors['biography'] = 'A biografia deve ter no máximo 10.000 caracteres.';
        }

        return $errors;
    }
}
