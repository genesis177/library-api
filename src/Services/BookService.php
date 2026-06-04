<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;

class BookService
{
    public function getUserBooks(int $userId): array
    {
        $db = Database::getInstance();

        $stmt = $db->prepare(
            'SELECT id, title FROM books WHERE user_id = ? AND deleted_at IS NULL ORDER BY id DESC'
        );
        $stmt->execute([$userId]);

        return $stmt->fetchAll();
    }

    public function getBook(int $bookId, int $userId): ?array
    {
        $db = Database::getInstance();

        $stmt = $db->prepare(
            'SELECT id, title, content FROM books WHERE id = ? AND user_id = ? AND deleted_at IS NULL'
        );
        $stmt->execute([$bookId, $userId]);
        $book = $stmt->fetch();

        return $book ?: null;
    }

    public function createBook(int $userId, string $title, string $content): array
    {
        $db = Database::getInstance();

        $stmt = $db->prepare(
            'INSERT INTO books (user_id, title, content) VALUES (?, ?, ?)'
        );
        $stmt->execute([$userId, $title, $content]);

        $id = (int) $db->lastInsertId();

        return [
            'id' => $id,
            'title' => $title,
        ];
    }

    public function updateBook(int $bookId, int $userId, string $title, string $content): bool
    {
        $db = Database::getInstance();

        $stmt = $db->prepare(
            'UPDATE books SET title = ?, content = ?, updated_at = NOW()
             WHERE id = ? AND user_id = ? AND deleted_at IS NULL'
        );
        $stmt->execute([$title, $content, $bookId, $userId]);

        return $stmt->rowCount() > 0;
    }

    public function deleteBook(int $bookId, int $userId): bool
    {
        $db = Database::getInstance();

        $stmt = $db->prepare(
            'UPDATE books SET deleted_at = NOW() WHERE id = ? AND user_id = ? AND deleted_at IS NULL'
        );
        $stmt->execute([$bookId, $userId]);

        return $stmt->rowCount() > 0;
    }

    public function restoreBook(int $bookId, int $userId): bool
    {
        $db = Database::getInstance();

        $stmt = $db->prepare(
            'UPDATE books SET deleted_at = NULL WHERE id = ? AND user_id = ? AND deleted_at IS NOT NULL'
        );
        $stmt->execute([$bookId, $userId]);

        return $stmt->rowCount() > 0;
    }
}
