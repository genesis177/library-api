<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;

class UserService
{
    public function getAllUsers(): array
    {
        $db = Database::getInstance();

        $stmt = $db->prepare('SELECT id, login FROM users ORDER BY id');
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function grantAccess(int $ownerId, int $grantedUserId): bool
    {
        $db = Database::getInstance();

        $stmt = $db->prepare('SELECT id FROM users WHERE id = ?');
        $stmt->execute([$grantedUserId]);

        if ($stmt->fetch() === false) {
            return false;
        }

        $stmt = $db->prepare(
            'SELECT id FROM library_access WHERE owner_id = ? AND granted_user_id = ?'
        );
        $stmt->execute([$ownerId, $grantedUserId]);

        if ($stmt->fetch() !== false) {
            return false;
        }

        $stmt = $db->prepare(
            'INSERT INTO library_access (owner_id, granted_user_id) VALUES (?, ?)'
        );
        $stmt->execute([$ownerId, $grantedUserId]);

        return true;
    }

    public function hasAccess(int $requestingUserId, int $targetUserId): bool
    {
        if ($requestingUserId === $targetUserId) {
            return true;
        }

        $db = Database::getInstance();

        $stmt = $db->prepare(
            'SELECT id FROM library_access WHERE owner_id = ? AND granted_user_id = ?'
        );
        $stmt->execute([$targetUserId, $requestingUserId]);

        return $stmt->fetch() !== false;
    }
}
