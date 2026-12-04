<?php

namespace app;

use Flight;
use app\core\BaseApplication;

class Application extends BaseApplication {
    public function init() {
        Flight::route('/', function() {
            echo 'Hello World!';

            $this->logger->debug('Served a text "Hello World"');
        });

        Flight::route('/json', function() {
            Flight::json([
                'hello' => 'world'
            ]);

            $this->logger->kritikal('Served a json "Hello World"');
        });

        Flight::start();
    }
}