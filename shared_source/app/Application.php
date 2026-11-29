<?php

namespace kodenkel;

use Flight;

class Application {
    public function __construct() {
        Flight::route('/', function() {
            echo 'Hello World!';
        });

        Flight::route('/json', function() {
            Flight::json([
                'hello' => 'world'
            ]);
        });

        Flight::start();
    }
}