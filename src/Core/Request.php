<?php

declare(strict_types=1);

namespace App\Core;

class Request
{
    public static function body(): array
    {
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';

        if (str_contains($contentType, 'application/json')) {
            $raw = file_get_contents('php://input');

            return json_decode($raw, true) ?? [];
        }

        if (str_contains($contentType, 'multipart/form-data')) {
            return $_POST;
        }

        return $_POST;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return $_GET[$key] ?? $default;
    }

    public static function file(string $key): ?array
    {
        return $_FILES[$key] ?? null;
    }
}
