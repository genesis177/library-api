<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Services\AuthService;

class AuthController
{
    private AuthService $authService;

    public function __construct()
    {
        $this->authService = new AuthService();
    }

    public function login(array $params): void
    {
        $body = Request::body();

        $login = trim($body['login'] ?? '');
        $password = $body['password'] ?? '';

        if (empty($login) || empty($password)) {
            Response::json(['error' => 'Login and password are required'], 422);

            return;
        }

        $result = $this->authService->login($login, $password);

        if ($result === null) {
            Response::json(['error' => 'Invalid login or password'], 401);

            return;
        }

        Response::json(['token' => $result]);
    }

    public function register(array $params): void
    {
        $body = Request::body();

        $login = trim($body['login'] ?? '');
        $password = $body['password'] ?? '';
        $passwordConfirm = $body['password_confirm'] ?? '';

        if (empty($login) || empty($password) || empty($passwordConfirm)) {
            Response::json(['error' => 'Login, password and password_confirm are required'], 422);

            return;
        }

        if ($password !== $passwordConfirm) {
            Response::json(['error' => 'Passwords do not match'], 422);

            return;
        }

        if (strlen($password) < 6) {
            Response::json(['error' => 'Password must be at least 6 characters'], 422);

            return;
        }

        $result = $this->authService->register($login, $password);

        if ($result === null) {
            Response::json(['error' => 'Login already taken'], 409);

            return;
        }

        Response::json(['token' => $result], 201);
    }
}
