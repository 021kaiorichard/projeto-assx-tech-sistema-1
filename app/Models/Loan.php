<?php

declare(strict_types=1);

namespace LibraryManager\Models;

use PDO;

/**
 * Emprestimos de exemplares para leitores.
 */
final class Loan extends Model
{
    protected string $table = 'loans';

    /** @return list<array<string, mixed>> */
    public function all(?string $search = null, ?string $status = null): array
    {
        $sql = 'SELECT l.*,
                       r.name AS reader_name,
                       c.inventory_code,
                       b.title AS book_title,
                       u.name AS user_name
                FROM loans l
                JOIN readers r ON r.id = l.reader_id
                JOIN copies c ON c.id = l.copy_id
                JOIN books b ON b.id = c.book_id
                JOIN users u ON u.id = l.user_id';

        $conditions = [];
        $params = [];

        if ($search !== null && $search !== '') {
            $conditions[] = '(r.name ILIKE ? OR b.title ILIKE ? OR c.inventory_code ILIKE ?)';
            $like = '%' . $search . '%';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }

        if ($status !== null && $status !== '') {
            $conditions[] = 'l.status = ?';
            $params[] = $status;
        }

        if ($conditions !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }

        $sql .= ' ORDER BY l.loaned_at DESC';

        $statement = self::db()->prepare($sql);
        $statement->execute($params);

        return $statement->fetchAll() ?: [];
    }

    /** @return array<string, mixed>|null */
    public function find(int $id): ?array
    {
        $statement = self::db()->prepare(
            'SELECT l.*, r.name AS reader_name, c.inventory_code, b.title AS book_title
             FROM loans l
             JOIN readers r ON r.id = l.reader_id
             JOIN copies c ON c.id = l.copy_id
             JOIN books b ON b.id = c.book_id
             WHERE l.id = ?'
        );
        $statement->execute([$id]);

        $row = $statement->fetch();

        return $row === false ? null : $row;
    }

    /**
     * Retorna emprestimos ativos (nao devolvidos).
     *
     * @return list<array<string, mixed>>
     */
    public function active(): array
    {
        $statement = self::db()->prepare(
            'SELECT l.*, r.name AS reader_name, c.inventory_code, b.title AS book_title
             FROM loans l
             JOIN readers r ON r.id = l.reader_id
             JOIN copies c ON c.id = l.copy_id
             JOIN books b ON b.id = c.book_id
             WHERE l.status = \'active\'
             ORDER BY l.due_date ASC'
        );
        $statement->execute();

        return $statement->fetchAll() ?: [];
    }

    /**
     * Retorna emprestimos atrasados (ativo e data de vencimento passada).
     *
     * @return list<array<string, mixed>>
     */
    public function overdue(): array
    {
        $statement = self::db()->prepare(
            'SELECT l.*, r.name AS reader_name, c.inventory_code, b.title AS book_title,
                    l.due_date - CURRENT_DATE AS dias_atraso
             FROM loans l
             JOIN readers r ON r.id = l.reader_id
             JOIN copies c ON c.id = l.copy_id
             JOIN books b ON b.id = c.book_id
             WHERE l.status = \'active\' AND l.due_date < CURRENT_DATE
             ORDER BY l.due_date ASC'
        );
        $statement->execute();

        return $statement->fetchAll() ?: [];
    }

    public function copyHasActiveLoan(int $copyId): bool
    {
        $statement = self::db()->prepare(
            "SELECT COUNT(*) FROM loans WHERE copy_id = ? AND status = 'active'"
        );
        $statement->execute([$copyId]);

        return (int) $statement->fetchColumn() > 0;
    }

    public function readerHasActiveLoan(int $readerId): bool
    {
        $statement = self::db()->prepare(
            "SELECT COUNT(*) FROM loans WHERE reader_id = ? AND status = 'active'"
        );
        $statement->execute([$readerId]);

        return (int) $statement->fetchColumn() > 0;
    }

    /**
     * @param array{reader_id: int, copy_id: int, user_id: int, loaned_at: string, due_date: string, notes?: string|null} $data
     */
    public function create(array $data): int
    {
        $statement = self::db()->prepare(
            'INSERT INTO loans (reader_id, copy_id, user_id, loaned_at, due_date, status, notes)
             VALUES (?, ?, ?, ?, ?, \'active\', ?)'
        );

        $statement->execute([
            $data['reader_id'],
            $data['copy_id'],
            $data['user_id'],
            $data['loaned_at'],
            $data['due_date'],
            $data['notes'] ?? null,
        ]);

        return (int) self::db()->lastInsertId();
    }

    /**
     * Marca o emprestimo como devolvido e registra a data de devolucao.
     */
    public function markReturned(int $id, string $returnedAt): void
    {
        $statement = self::db()->prepare(
            'UPDATE loans SET status = \'returned\', returned_at = ? WHERE id = ?'
        );
        $statement->execute([$returnedAt, $id]);
    }

    public function delete(int $id): void
    {
        $statement = self::db()->prepare('DELETE FROM loans WHERE id = ?');
        $statement->execute([$id]);
    }
}
