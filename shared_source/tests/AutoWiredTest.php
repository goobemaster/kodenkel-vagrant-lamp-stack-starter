<?php

namespace app\core;

use PHPUnit\Framework\TestCase;
use Pimple\Psr11\Container as PsrContainer;
use Pimple\Container as PimpleContainer;
use stdClass;

// Wrapper class for testing - manages a real PsrContainer instance
class TestPsrContainer {
    private PsrContainer $container;
    
    public function __construct(PsrContainer $container) {
        $this->container = $container;
    }
    
    public function has(string $id) {
        return $this->container->has($id);
    }
    
    public function get(string $id) {
        return $this->container->get($id);
    }

    public function getContainer() {
        return $this->container;
    }
}

class AutoWiredTest extends TestCase {
    public function testInjectWithAutowiredProperty() {
        // Create a real PsrContainer instance
        $realContainer = new PimpleContainer();

        // Set up the real container with a service
        $service = new stdClass();
        $realContainer['service'] = $service;

        // Create a test object with an @autowired property
        $testObject = new class {
            /**
             * @autowired
             */
            public mixed $service;
        };
        
        // Wrap it in our test container
        $testContainer = new TestPsrContainer(new PsrContainer($realContainer));

        // Inject dependencies
        AutoWired::inject($testContainer->getContainer(), $testObject);
    
        // Assert that the service was injected
        $this->assertSame($service, $testObject->service);
    }
    
    public function testInjectWithoutAutowiredProperty() {
        // Create a real PsrContainer instance
        $realContainer = new PsrContainer(new PimpleContainer());

        // Create a test object without @autowired property
        $testObject = new class {
            public mixed $regularProperty;
        };

        // Wrap it in our test container
        $testContainer = new TestPsrContainer($realContainer);
                
        // Inject dependencies
        AutoWired::inject($testContainer->getContainer(), $testObject);
        
        // Assert that regular property remains unchanged
        $this->assertNull($testObject->regularProperty ?? null);
    }
    
    public function testInjectWithNonExistentService() {
        // Create a real PsrContainer instance
        $realContainer = new PsrContainer(new PimpleContainer());

        // Create a test object with an @autowired property
        $testObject = new class {
            /**
             * @autowired
             */
            public mixed $service;
        };

        // Wrap it in our test container
        $testContainer = new TestPsrContainer($realContainer);
                
        // Inject dependencies (no service set in container)
        AutoWired::inject($testContainer->getContainer(), $testObject);
        
        // Assert that service remains null or unchanged
        $this->assertNull($testObject->service ?? null);
    }
    
    public function testInjectWithMultipleProperties() {
        // Create a real PsrContainer instance
        $realContainer = new PimpleContainer();
        
        // Set up the real container with services
        $service1 = new stdClass();
        $service2 = new stdClass();
        $realContainer['service1'] = $service1;
        $realContainer['service2'] = $service2;

        // Create a test object with multiple properties
        $testObject = new class {
            /**
             * @autowired
             */
            public mixed $service1;
            
            /**
             * @autowired
             */
            public mixed $service2;
            
            public mixed $regularProperty;
        };

        // Wrap it in our test container
        $testContainer = new TestPsrContainer(new PsrContainer($realContainer));
        
        // Inject dependencies
        AutoWired::inject($testContainer->getContainer(), $testObject);
        
        // Assert that both services were injected
        $this->assertSame($service1, $testObject->service1);
        $this->assertSame($service2, $testObject->service2);
        $this->assertNull($testObject->regularProperty ?? null);
    }
}