<?php

declare(strict_types=1);

use tthe\Bagatelle\Application;

ini_set('memory_limit', '256M');

$appRoot = dirname(__DIR__);

require_once $appRoot . '/../vendor/autoload.php';

(new Application($appRoot)->console)();
