<?php

require_once(__DIR__ . '/../vendor/autoload.php');

use Dotenv\Dotenv;
use Pimple\Container;
use Pimple\Psr11\Container as PsrContainer;
use app\Application;
use app\core\LoggerWrapper;

try {

    // Loading .env variables into $ENV[]
    $dotenv = Dotenv::createImmutable(__DIR__ . '/..');
    $dotenv->load();
    $dotenv->required(['ENVIRONMENT', 'LOG_PATH', 'LOGGER_CLASS', 'LOGGER_LEVEL']);

    // PHP error reporting on dev environment only
    if (strtolower($_ENV['ENVIRONMENT']) == 'development') ini_set('display_errors', '1');

    // Creating application wide container
    $container = new Container();

    // Adding logger to the container, by returning a new instance
    $container['logger'] = fn($c) => new LoggerWrapper(
        $_ENV['LOGGER_CLASS'],
        realpath(__DIR__ . $_ENV['LOG_PATH']),
        strtolower($_ENV['LOGGER_LEVEL'])
    );

    // Passing a Psr-11 compatible version of the container
    $appContainer = new PsrContainer($container);
    $app = new Application($appContainer);

} catch (Exception $e) {

    if (strtolower($_ENV['ENVIRONMENT']) == 'development') echo $e->getMessage();
    header('HTTP/1.1 500 Internal Server Error');
    exit(1);
    
}