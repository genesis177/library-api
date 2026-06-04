<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Services\BookService;
use App\Services\UserService;

class BookController
{
    private BookService $bookService;
    private UserService $userService;

    public function __construct()
    {
        $this->bookService = new BookService();
        $this->userService = new UserService();
    }

    public function index(array $params): void
    {
        $currentUser = $params['__user'];
        $books = $this->bookService->getUserBooks((int) $currentUser['id']);
        Response::json(['books' => $books]);
    }

    public function show(array $params): void
    {
        $currentUser = $params['__user'];
        $bookId = (int) $params['id'];

        $book = $this->bookService->getBook($bookId, (int) $currentUser['id']);

        if ($book === null) {
            Response::json(['error' => 'Book not found or access denied'], 404);

            return;
        }

        Response::json(['book' => $book]);
    }

    public function store(array $params): void
    {
        $currentUser = $params['__user'];
        $body = Request::body();

        $title = trim($body['title'] ?? '');
        $content = $body['content'] ?? '';

        $uploadedFile = Request::file('file');
        if (!empty($uploadedFile) && $uploadedFile['error'] === UPLOAD_ERR_OK) {
            $mimeType = mime_content_type($uploadedFile['tmp_name']);
            $allowedTypes = ['text/plain', 'text/html'];

            if (!in_array($mimeType, $allowedTypes, true)) {
                Response::json(['error' => 'Only .txt files are allowed'], 422);

                return;
            }

            $content = file_get_contents($uploadedFile['tmp_name']);

            if ($content === false) {
                Response::json(['error' => 'Failed to read uploaded file'], 500);

                return;
            }
        }

        if (empty($title)) {
            Response::json(['error' => 'Title is required'], 422);

            return;
        }

        if (empty($content)) {
            Response::json(['error' => 'Content or file is required'], 422);

            return;
        }

        $book = $this->bookService->createBook((int) $currentUser['id'], $title, $content);

        Response::json(['book' => $book], 201);
    }

    public function update(array $params): void
    {
        $currentUser = $params['__user'];
        $bookId = (int) $params['id'];
        $body = Request::body();

        $title = trim($body['title'] ?? '');
        $content = $body['content'] ?? '';

        if (empty($title) || empty($content)) {
            Response::json(['error' => 'Title and content are required'], 422);

            return;
        }

        $result = $this->bookService->updateBook($bookId, (int) $currentUser['id'], $title, $content);

        if (!$result) {
            Response::json(['error' => 'Book not found or access denied'], 404);

            return;
        }

        Response::json(['message' => 'Book updated successfully']);
    }

    public function destroy(array $params): void
    {
        $currentUser = $params['__user'];
        $bookId = (int) $params['id'];

        $result = $this->bookService->deleteBook($bookId, (int) $currentUser['id']);

        if (!$result) {
            Response::json(['error' => 'Book not found or access denied'], 404);

            return;
        }

        Response::json(['message' => 'Book deleted successfully']);
    }

    public function restore(array $params): void
    {
        $currentUser = $params['__user'];
        $bookId = (int) $params['id'];

        $result = $this->bookService->restoreBook($bookId, (int) $currentUser['id']);

        if (!$result) {
            Response::json(['error' => 'Book not found or already active'], 404);

            return;
        }

        Response::json(['message' => 'Book restored successfully']);
    }

    public function userBooks(array $params): void
    {
        $currentUser = $params['__user'];
        $targetUserId = (int) $params['userId'];

        $hasAccess = $this->userService->hasAccess((int) $currentUser['id'], $targetUserId);

        if (!$hasAccess) {
            Response::json(['error' => 'Access denied to this library'], 403);

            return;
        }

        $books = $this->bookService->getUserBooks($targetUserId);
        Response::json(['books' => $books]);
    }

    public function saveFound(array $params): void
    {
        $currentUser = $params['__user'];
        $body = Request::body();

        $title = trim($body['title'] ?? '');
        $content = trim($body['description'] ?? $body['url'] ?? '');

        if (empty($title) || empty($content)) {
            Response::json(['error' => 'Title and description or url are required'], 422);

            return;
        }

        $book = $this->bookService->createBook((int) $currentUser['id'], $title, $content);

        Response::json(['book' => $book], 201);
    }
}
