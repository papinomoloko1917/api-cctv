<?php

declare(strict_types=1);

namespace App\Container;

use App\Http\Request;
use App\Http\WebhookController;
use App\Logging\Logger;
use App\Support\Config;

final class Container
{
    private ?Logger $logger = null;
    public function __construct(
        private readonly Config $config
    ) {
    }

    public function getWebhookController(): WebhookController
    {
        return new WebhookController($this->getRequest(), $this->getLogger());
    }
    public function getRequest(): Request
    {
        return new Request();
    }
    public function getLogger(): Logger
    {
        if ($this->logger === null) {
            $filePath = $this->config->path('LOG_FILE');
            $this->logger = new Logger($filePath);
        }

        return $this->logger;
    }
}
