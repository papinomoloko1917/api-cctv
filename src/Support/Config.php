<?php

declare(strict_types=1);

namespace App\Support;

use RuntimeException;

final class Config
{
    public function get(string $key, ?string $default = null): ?string
    {
        return $_ENV[$key] ?? $default;
    }
    public function required(string $key): string
    {
        $value = $this->get($key);
        if ($value === null || $value === '') {
            throw new RuntimeException("Missing required config value: {$key}");
        }
        return $value;
    }
    public function path(string $key): string
    {
        $value = $this->required($key);

        if (str_starts_with($value, '/')) {
            return $value;
        }

        return APP_PATH . '/' . $value;
    }
}
