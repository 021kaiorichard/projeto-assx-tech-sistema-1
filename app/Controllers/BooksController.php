<?php

declare(strict_types=1);

namespace LibraryManager\Controllers;

use LibraryManager\Core\Request;
use LibraryManager\Core\Session;
use LibraryManager\Models\Author;
use LibraryManager\Models\Book;
use LibraryManager\Models\Category;
use LibraryManager\Models\Publisher;

/**
 * CRUD de livros (obras do acervo) com autores e categorias.
 */
final class BooksController extends Controller
{
    public function index(Request $request): void
    {
        $search = trim((string) $request->input('q', ''));

        $this->view('books/index', [
            'pageTitle' => 'Livros',
            'books' => (new Book())->all($search !== '' ? $search : null),
            'search' => $search,
            'flashSuccess' => Session::pullFlash('success'),
            'flashError' => Session::pullFlash('error'),
        ]);
    }

    public function create(Request $request): void
    {
        $this->view('books/form', [
            'pageTitle' => 'Novo livro',
            'book' => null,
            'authorIds' => [],
            'categoryIds' => [],
            'authors' => (new Author())->all(),
            'categories' => (new Category())->all(),
            'publishers' => (new Publisher())->all(),
            'errors' => Session::pullFlash('errors', []),
            'old' => Session::pullFlash('old', []),
        ]);
    }

    public function store(Request $request): void
    {
        $data = $this->extract($request);
        $authorIds = $this->idsFrom($request, 'author_ids');
        $categoryIds = $this->idsFrom($request, 'category_ids');
        $errors = $this->validate($data, null);

        if ($errors !== []) {
            Session::flash('old', $data + ['author_ids' => $authorIds, 'category_ids' => $categoryIds]);
            $this->redirectWith('/livros/create', 'errors', $errors);

            return;
        }

        (new Book())->create($data, $authorIds, $categoryIds);

        $this->redirectWith('/livros', 'success', 'Livro cadastrado com sucesso.');
    }

    public function edit(Request $request, string $id): void
    {
        $bookModel = new Book();
        $book = $bookModel->find((int) $id);

        if ($book === null) {
            $this->abort(404, 'Livro não encontrado.');
        }

        $this->view('books/form', [
            'pageTitle' => 'Editar livro',
            'book' => $book,
            'authorIds' => $bookModel->authorIds((int) $id),
            'categoryIds' => $bookModel->categoryIds((int) $id),
            'authors' => (new Author())->all(),
            'categories' => (new Category())->all(),
            'publishers' => (new Publisher())->all(),
            'errors' => Session::pullFlash('errors', []),
            'old' => Session::pullFlash('old', []),
        ]);
    }

    public function update(Request $request, string $id): void
    {
        $bookModel = new Book();

        if ($bookModel->find((int) $id) === null) {
            $this->abort(404, 'Livro não encontrado.');
        }

        $data = $this->extract($request);
        $authorIds = $this->idsFrom($request, 'author_ids');
        $categoryIds = $this->idsFrom($request, 'category_ids');
        $errors = $this->validate($data, (int) $id);

        if ($errors !== []) {
            Session::flash('old', $data + ['author_ids' => $authorIds, 'category_ids' => $categoryIds]);
            $this->redirectWith("/livros/{$id}/edit", 'errors', $errors);

            return;
        }

        $bookModel->update((int) $id, $data, $authorIds, $categoryIds);

        $this->redirectWith('/livros', 'success', 'Livro atualizado com sucesso.');
    }

    public function destroy(Request $request, string $id): void
    {
        $bookModel = new Book();

        if ($bookModel->find((int) $id) === null) {
            $this->abort(404, 'Livro não encontrado.');
        }

        try {
            $bookModel->delete((int) $id);
        } catch (\Throwable) {
            $this->redirectWith('/livros', 'error', 'Não foi possível excluir: o livro possui exemplares com histórico de empréstimos.');

            return;
        }

        $this->redirectWith('/livros', 'success', 'Livro excluído com sucesso.');
    }

    /**
     * @return array<string, mixed>
     */
    private function extract(Request $request): array
    {
        $isbn = trim((string) $request->input('isbn', ''));
        $year = trim((string) $request->input('publication_year', ''));
        $publisherId = (string) $request->input('publisher_id', '');

        return [
            'isbn' => $isbn !== '' ? $isbn : null,
            'title' => trim((string) $request->input('title', '')),
            'subtitle' => $this->nullable($request->input('subtitle')),
            'publisher_id' => $publisherId !== '' ? (int) $publisherId : null,
            'publication_year' => $year !== '' ? (int) $year : null,
            'edition' => $this->nullable($request->input('edition')),
            'synopsis' => $this->nullable($request->input('synopsis')),
        ];
    }

    private function nullable(mixed $value): ?string
    {
        $trimmed = trim((string) ($value ?? ''));

        return $trimmed !== '' ? $trimmed : null;
    }

    /**
     * @return list<int>
     */
    private function idsFrom(Request $request, string $key): array
    {
        $raw = $request->input($key, []);

        if (!is_array($raw)) {
            return [];
        }

        $ids = array_map('intval', $raw);

        return array_values(array_filter($ids, static fn (int $id): bool => $id > 0));
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, string>
     */
    private function validate(array $data, ?int $ignoreId): array
    {
        $errors = [];

        if (mb_strlen((string) $data['title']) < 2) {
            $errors['title'] = 'Informe o título do livro (mínimo 2 caracteres).';
        }

        if ($data['isbn'] !== null) {
            if (mb_strlen((string) $data['isbn']) > 20) {
                $errors['isbn'] = 'O ISBN deve ter no máximo 20 caracteres.';
            } elseif ((new Book())->isbnTaken((string) $data['isbn'], $ignoreId)) {
                $errors['isbn'] = 'Já existe um livro com este ISBN.';
            }
        }

        if ($data['publication_year'] !== null) {
            $year = (int) $data['publication_year'];

            if ($year < 1400 || $year > (int) date('Y') + 1) {
                $errors['publication_year'] = 'Informe um ano entre 1400 e ' . ((int) date('Y') + 1) . '.';
            }
        }

        if ($data['publisher_id'] !== null && (new Publisher())->find((int) $data['publisher_id']) === null) {
            $errors['publisher_id'] = 'A editora selecionada não existe mais.';
        }

        return $errors;
    }
}
