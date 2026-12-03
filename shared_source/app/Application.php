<?php

namespace app;

use Flight;
use app\core\LoggerWrapper;

class Application {
    public function __construct(LoggerWrapper $logger) {
        Flight::route('/', function() use ($logger) {
            echo 'Hello World!';

            $logger->debug('Served a text "Hello World"');
        });

        Flight::route('/json', function() use ($logger) {
            Flight::json([
                'hello' => 'world'
            ]);

            $logger->kritikal('Served a json "Hello World"');
        });

        Flight::start();
    }
}