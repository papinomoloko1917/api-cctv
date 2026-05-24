<?php

declare(strict_types=1);

use App\App;
use App\Container\Container;
use App\Support\Config;
use App\Support\Env;

define('APP_PATH', dirname(__DIR__));

require APP_PATH . '/vendor/autoload.php';

$envPath = APP_PATH . '/.env';

Env::load($envPath);

$config = new Config();

date_default_timezone_set($config->get('APP_TIMEZONE', 'Europe/Moscow'));

$container = new Container($config);

$app = new App($container);

$app->run();
