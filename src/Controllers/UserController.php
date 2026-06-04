<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Services\UserService;

class UserController
{
    private UserService $userService;

    public function __construct()
    {
        $this->userService = new UserService();
    }

    public function index(array $params): void
    {
        $users = $this->userService->getAllUsers();
        Response::json(['users' => $users]);
    }

    public function grantAccess(array $params): void
    {
        $currentUser = $params['__user'];
        $body = Request::body();

        $targetUserId = (int) ($body['user_id'] ?? 0);

        if ($targetUserId <= 0) {
            Response::json(['error' => 'user_id is required'], 422);

            return;
        }

        if ($targetUserId === (int) $currentUser['id']) {
            Response::json(['error' => 'You cannot grant access to yourself'], 422);

            return;
        }

        $result = $this->userService->grantAccess((int) $currentUser['id'], $targetUserId);

        if (!$result) {
            Response::json(['error' => 'User not found or access already granted'], 404);

            return;
        }

        Response::json(['message' => 'Access granted successfully']);
    }
}
