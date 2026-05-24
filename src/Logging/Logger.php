<?php

declare(strict_types=1);

namespace App\Logging;

final class Logger
{
    public function __construct(
        private readonly string $filePath
    ) {
    }
    public function info(string $message, array $context = []): void
    {
        $this->write('INFO', $message, $context);
    }
    public function error(string $message, array $context = []): void
    {
        $this->write('ERROR', $message, $context);
    }
    private function write(string $level, string $message, array $context = []): void
    {
        $date = date('d-m-Y H:i:s');

        $contextJson = $context === []
            ? ''
            : ' ' . json_encode($context, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        $line = sprintf("[%s] %s: %s%s\n", $date, $level, $message, $contextJson);

        file_put_contents($this->filePath, $line, FILE_APPEND | LOCK_EX);
    }
}
