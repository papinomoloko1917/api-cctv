<?php

declare(strict_types=1);

namespace App\Http;

final class Request
{
    public function method(): string
    {
        return $_SERVER['REQUEST_METHOD'] ?? 'GET';
    }
    public function body(): string
    {
        return file_get_contents('php://input') ?: '';
    }
}
