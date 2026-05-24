<?php

declare(strict_types=1);

namespace App\Http;

use App\Logging\Logger;

final class WebhookController
{
    public function __construct(
        private readonly Request $request,
        private readonly Logger $logger
    ) {
    }
    public function handle(): void
    {
        $this->logger->info('Webhook request received', [
            'method' => $this->request->method(),
        ]);

        if ($this->request->method() !== 'POST') {
            http_response_code(405);
            echo 'Method Not Allowed';

            return;
        }

        $rawBody = $this->request->body();

        http_response_code(200);
        echo 'Ok';

        $this->logger->info('Webhook body received', [
            'body' => $rawBody,
        ]);
    }
}
