<?php

require_once(__DIR__ . '/../vendor/autoload.php');

ini_set('display_errors', '1');

use app\Application;
use app\core\LoggerWrapper;
use Psr\Log\LogLevel;
use Katzgrau\KLogger\Logger as KLogger;

const WRITABLE_PATH = __DIR__ . '/../writable';
const LOG_PATH = WRITABLE_PATH . '/logs';

try {
    $logger = new LoggerWrapper(KLogger::class, realpath(LOG_PATH), LogLevel::DEBUG);
} catch (Exception $e) {
    echo $e->getMessage();
    exit(1);
}

$app = new Application($logger);