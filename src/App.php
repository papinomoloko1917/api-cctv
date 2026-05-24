<?php

declare(strict_types=1);

namespace App;

use App\Container\Container;
use Throwable;

final class App
{
    public function __construct(
        private Container $container
    ) {
    }
    public function run(): void
    {
        try {
            $controller = $this->container->getWebhookController();

            $controller->handle();
        } catch (Throwable $e) {
            $logger = $this->container->getLogger();
            $logger->error(
                'Unhandled application error',
                [
                    'message' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                ]
            );

            http_response_code(500);
            echo 'Internal Server Error';
        }
    }
}
