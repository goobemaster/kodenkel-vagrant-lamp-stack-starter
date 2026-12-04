<?php

namespace app\core;

use ReflectionClass;
use Pimple\Psr11\Container as PsrContainer;

/**
 * Base class for autowired components that automatically inject dependencies.
 * 
 * This abstract class provides a mechanism for automatic dependency injection
 * where properties annotated with @autowired are automatically
 * populated from the dependency container based on property names.
 * 
 * @author Gabor Major
 */
abstract class AutoWired {
    /**
     * Constructor that triggers automatic dependency injection
     * 
     * @param PsrContainer|null $container Optional container instance, uses global container $GLOBALS['appContainer'] if null
     */
    public function __construct(?PsrContainer $container) {
        $this->inject($container == null ? $GLOBALS['appContainer'] : $container, $this);
    }

    /**
     * Inject dependencies into the given object based on @autowired annotations
     * 
     * This method uses reflection to examine properties and injects services
     * from the container where property names match service identifiers.
     * 
     * @param PsrContainer $container The dependency container to resolve services from
     * @param mixed $object The object to inject dependencies into
     * 
     * @return mixed The object with injected dependencies
     */
    public static final function inject(PsrContainer $container, mixed $object) {
        $reflection = new ReflectionClass($object);
        $properties = $reflection->getProperties();
        
        foreach ($properties as $property) {
            $docComment = $property->getDocComment();
            
            if ($docComment && strpos($docComment, '@autowired') !== false) {
                $propertyName = $property->getName();
                
                // Check if container has this service
                if ($container->has($propertyName)) {
                    $property->setAccessible(true);
                    $property->setValue($object, $container->get($propertyName));
                }
            }
        }
        
        return $object;
    }
}