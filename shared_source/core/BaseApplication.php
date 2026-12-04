<?php

namespace app\core;

use Pimple\Psr11\Container as PsrContainer;
use app\core\AutoWired;
use app\core\LoggerWrapper;

abstract class BaseApplication extends AutoWired {
    /** @autowired */
    protected LoggerWrapper $logger;

    public function __construct(?PsrContainer $container = null) {
        parent::__construct($container);

        $this->init();
    }

    public abstract function init();
}