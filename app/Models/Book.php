<?php

declare(strict_types=1);

namespace LibraryManager\Models;

use PDO;

/**
 * Livros (obras do acervo) com relacionamentos N:N.
 */
final class Book extends Model
{
    protected string $table = 'books';

    /**
     * @return list<array<string, mixed>>
     */
    public function all(?string $search = null): array
    {
        $sql = 'SELECT b.id, b.isbn, b.title, b.subtitle, b.publication_year, b.edition,
                       b.publisher_id, p.name AS publisher_name,
                       COALESCE((
                           SELECT string_agg(a.name, \', \' ORDER BY a.name)
                           FROM book_authors ba JOIN authors a ON a.id = ba.author_id
                           WHERE ba.book_id = b.id
                       ), \'\') AS authors,
                       COALESCE((
                           SELECT string_agg(c.name, \', \' ORDER BY c.name)
                           FROM book_categories bc JOIN categories c ON c.id = bc.category_id
                           WHERE bc.book_id = b.id
                       ), \'\') AS categories,
                       (SELECT COUNT(*) FROM copies cp WHERE cp.book_id = b.id) AS copies_count
                FROM books b
                LEFT JOIN publishers p ON p.id = b.publisher_id';

        $params = [];

        if ($search !== null && $search !== '') {
            $sql .= ' WHERE b.title ILIKE ? OR b.isbn ILIKE ?';
            $like = '%' . $search . '%';
            $params = [$like, $like];
        }

        $sql .= ' ORDER BY b.title';

        $statement = self::db()->prepare($sql);
        $statement->execute($params);

        return $statement->fetchAll() ?: [];
    }

    /**
     * @return array<string, mixed>|null
     */
    public function find(int $id): ?array
    {
        $statement = self::db()->prepare(
            'SELECT b.*, p.name AS publisher_name
             FROM books b
             LEFT JOIN publishers p ON p.id = b.publisher_id
             WHERE b.id = ?'
        );
        $statement->execute([$id]);

        $row = $statement->fetch();

        return $row === false ? null : $row;
    }

    /** @return list<int> */
    public function authorIds(int $bookId): array
    {
        $statement = self::db()->prepare(
            'SELECT author_id FROM book_authors WHERE book_id = ? ORDER BY author_id'
        );
        $statement->execute([$bookId]);

        return array_map('intval', $statement->fetchAll(PDO::FETCH_COLUMN) ?: []);
    }

    /** @return list<int> */
    public function categoryIds(int $bookId): array
    {
        $statement = self::db()->prepare(
            'SELECT category_id FROM book_categories WHERE book_id = ? ORDER BY category_id'
        );
        $statement->execute([$bookId]);

        return array_map('intval', $statement->fetchAll(PDO::FETCH_COLUMN) ?: []);
    }

    public function isbnTaken(string $isbn, ?int $ignoreId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM books WHERE isbn = ?';
        $params = [$isbn];

        if ($ignoreId !== null) {
            $sql .= ' AND id <> ?';
            $params[] = $ignoreId;
        }

        $statement = self::db()->prepare($sql);
        $statement->execute($params);

        return (int) $statement->fetchColumn() > 0;
    }

    /**
     * Cria o livro e substitui os vinculos com autores/categorias.
     *
     * @param array<string, mixed> $data
     * @param list<int> $authorIds
     * @param list<int> $categoryIds
     */
    public function create(array $data, array $authorIds, array $categoryIds): int
    {
        $pdo = self::db();
        $pdo->beginTransaction();

        try {
            $statement = $pdo->prepare(
                'INSERT INTO books (isbn, title, subtitle, publisher_id, publication_year, edition, synopsis)
                 VALUES (?, ?, ?, ?, ?, ?, ?)'
            );

            $statement->execute([
                $data['isbn'],
                $data['title'],
                $data['subtitle'],
                $data['publisher_id'],
                $data['publication_year'],
                $data['edition'],
                $data['synopsis'],
            ]);

            $bookId = (int) $pdo->lastInsertId();

            $this->syncAuthors($bookId, $authorIds);
            $this->syncCategories($bookId, $categoryIds);

            $pdo->commit();

            return $bookId;
        } catch (\Throwable $exception) {
            $pdo->rollBack();

            throw $exception;
        }
    }

    /**
     * @param array<string, mixed> $data
     * @param list<int> $authorIds
     * @param list<int> $categoryIds
     */
    public function update(int $id, array $data, array $authorIds, array $categoryIds): void
    {
        $pdo = self::db();
        $pdo->beginTransaction();

        try {
            $statement = $pdo->prepare(
                'UPDATE books SET isbn = ?, title = ?, subtitle = ?, publisher_id = ?,
                        publication_year = ?, edition = ?, synopsis = ?
                 WHERE id = ?'
            );

            $statement->execute([
                $data['isbn'],
                $data['title'],
                $data['subtitle'],
                $data['publisher_id'],
                $data['publication_year'],
                $data['edition'],
                $data['synopsis'],
                $id,
            ]);

            $this->syncAuthors($id, $authorIds);
            $this->syncCategories($id, $categoryIds);

            $pdo->commit();
        } catch (\Throwable $exception) {
            $pdo->rollBack();

            throw $exception;
        }
    }

    public function delete(int $id): void
    {
        $statement = self::db()->prepare('DELETE FROM books WHERE id = ?');
        $statement->execute([$id]);
    }

    /**
     * @param list<int> $authorIds
     */
    private function syncAuthors(int $bookId, array $authorIds): void
    {
        $pdo = self::db();

        $delete = $pdo->prepare('DELETE FROM book_authors WHERE book_id = ?');
        $delete->execute([$bookId]);

        $insert = $pdo->prepare(
            'INSERT INTO book_authors (book_id, author_id) VALUES (?, ?)'
        );

        foreach (array_unique($authorIds) as $authorId) {
            $insert->execute([$bookId, $authorId]);
        }
    }

    /**
     * @param list<int> $categoryIds
     */
    private function syncCategories(int $bookId, array $categoryIds): void
    {
        $pdo = self::db();

        $delete = $pdo->prepare('DELETE FROM book_categories WHERE book_id = ?');
        $delete->execute([$bookId]);

        $insert = $pdo->prepare(
            'INSERT INTO book_categories (book_id, category_id) VALUES (?, ?)'
        );

        foreach (array_unique($categoryIds) as $categoryId) {
            $insert->execute([$bookId, $categoryId]);
        }
    }
}
