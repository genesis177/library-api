<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;

class AuthService
{
    public function login(string $login, string $password): ?string
    {
        $db = Database::getInstance();

        $stmt = $db->prepare('SELECT id, password_hash FROM users WHERE login = ?');
        $stmt->execute([$login]);
        $user = $stmt->fetch();

        if ($user === false) {
            return null;
        }

        if (!password_verify($password, $user['password_hash'])) {
            return null;
        }

        $token = $this->generateToken();

        $stmt = $db->prepare('UPDATE users SET token = ? WHERE id = ?');
        $stmt->execute([$token, $user['id']]);

        return $token;
    }

    public function register(string $login, string $password): ?string
    {
        $db = Database::getInstance();

        $stmt = $db->prepare('SELECT id FROM users WHERE login = ?');
        $stmt->execute([$login]);

        if ($stmt->fetch() !== false) {
            return null;
        }

        $passwordHash = password_hash($password, PASSWORD_BCRYPT);
        $token = $this->generateToken();

        $stmt = $db->prepare('INSERT INTO users (login, password_hash, token) VALUES (?, ?, ?)');
        $stmt->execute([$login, $passwordHash, $token]);

        return $token;
    }

    private function generateToken(): string
    {
        return bin2hex(random_bytes(32));
    }
}
