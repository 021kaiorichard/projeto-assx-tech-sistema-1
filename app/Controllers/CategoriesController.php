<?php

declare(strict_types=1);

namespace LibraryManager\Controllers;

use LibraryManager\Core\Request;
use LibraryManager\Core\Session;
use LibraryManager\Models\Category;

/**
 * CRUD de categorias.
 */
final class CategoriesController extends Controller
{
    public function index(Request $request): void
    {
        $search = trim((string) $request->input('q', ''));

        $this->view('categories/index', [
            'pageTitle' => 'Categorias',
            'categories' => (new Category())->all($search !== '' ? $search : null),
            'search' => $search,
            'flashSuccess' => Session::pullFlash('success'),
            'flashError' => Session::pullFlash('error'),
        ]);
    }

    public function create(Request $request): void
    {
        $this->view('categories/form', [
            'pageTitle' => 'Nova categoria',
            'category' => null,
            'errors' => Session::pullFlash('errors', []),
            'old' => Session::pullFlash('old', []),
        ]);
    }

    public function store(Request $request): void
    {
        [$name, $description] = $this->extract($request);
        $errors = $this->validate($name, $description, null);

        if ($errors !== []) {
            Session::flash('old', ['name' => $name, 'description' => $description ?? '']);
            $this->redirectWith('/categorias/create', 'errors', $errors);

            return;
        }

        (new Category())->create($name, $description);

        $this->redirectWith('/categorias', 'success', 'Categoria criada com sucesso.');
    }

    public function edit(Request $request, string $id): void
    {
        $category = (new Category())->find((int) $id);

        if ($category === null) {
            $this->abort(404, 'Categoria não encontrada.');
        }

        $this->view('categories/form', [
            'pageTitle' => 'Editar categoria',
            'category' => $category,
            'errors' => Session::pullFlash('errors', []),
            'old' => Session::pullFlash('old', []),
        ]);
    }

    public function update(Request $request, string $id): void
    {
        $categoryModel = new Category();

        if ($categoryModel->find((int) $id) === null) {
            $this->abort(404, 'Categoria não encontrada.');
        }

        [$name, $description] = $this->extract($request);
        $errors = $this->validate($name, $description, (int) $id);

        if ($errors !== []) {
            Session::flash('old', ['name' => $name, 'description' => $description ?? '']);
            $this->redirectWith("/categorias/{$id}/edit", 'errors', $errors);

            return;
        }

        $categoryModel->update((int) $id, $name, $description);

        $this->redirectWith('/categorias', 'success', 'Categoria atualizada com sucesso.');
    }

    public function destroy(Request $request, string $id): void
    {
        $categoryModel = new Category();

        if ($categoryModel->find((int) $id) === null) {
            $this->abort(404, 'Categoria não encontrada.');
        }

        $categoryModel->delete((int) $id);

        $this->redirectWith('/categorias', 'success', 'Categoria excluída com sucesso.');
    }

    /**
     * @return array{0: string, 1: string|null}
     */
    private function extract(Request $request): array
    {
        $name = trim((string) $request->input('name', ''));
        $description = trim((string) $request->input('description', ''));

        return [$name, $description !== '' ? $description : null];
    }

    /**
     * @return array<string, string>
     */
    private function validate(string $name, ?string $description, ?int $ignoreId): array
    {
        $errors = [];

        if (mb_strlen($name) < 2) {
            $errors['name'] = 'Informe o nome da categoria (mínimo 2 caracteres).';
        } elseif (mb_strlen($name) > 100) {
            $errors['name'] = 'O nome deve ter no máximo 100 caracteres.';
        } elseif ((new Category())->nameTaken($name, $ignoreId)) {
            $errors['name'] = 'Já existe uma categoria com este nome.';
        }

        if ($description !== null && mb_strlen($description) > 255) {
            $errors['description'] = 'A descrição deve ter no máximo 255 caracteres.';
        }

        return $errors;
    }
}
