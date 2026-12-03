<?php

namespace app\core;

use InvalidArgumentException;
use Psr\Log\LoggerInterface;
use Psr\Log\LogLevel;
use Katzgrau\KLogger\Logger as KLogger;

/**
 * A PSR-3 compliant logger wrapper that provides a unified interface for different logging implementations.
 *
 * This wrapper allows developers to use any PSR-3 compliant logging library by providing its fully qualified
 * class name during instantiation. It supports both explicit method calls and magic methods for logging levels,
 * with intelligent fallback behavior when logging levels are not supported by the underlying implementation.
 *
 * The wrapper ensures compatibility with various logging libraries while maintaining a consistent API.
 * When a logging level is not available in the underlying implementation, it falls back to the 'info' level
 * to prevent runtime errors and maintain application stability.
 *
 * @author Gabor Major
 * @implements \Psr\Log\LoggerInterface
 */
final class LoggerWrapper implements LoggerInterface {
    private LoggerInterface $logger;

    private static array $supportedLoggers = [KLogger::class];
    private static array $loggingLevels = ['debug', 'info', 'notice', 'warning', 'error', 'critical', 'alert', 'emergency'];
    private static string $fallbackLevel = 'info';    
    
    public function __construct(string $loggerClass, string $logPath = '', string $logLevel = LogLevel::DEBUG) {
        // Check if the class exists and locatable
        if (!class_exists($loggerClass)) {
            throw new InvalidArgumentException("Logger class {$loggerClass} does not exist!");
        }
        
        // Check if the class is supported
        if (!in_array($loggerClass, self::$supportedLoggers)) {
            throw new InvalidArgumentException("{$loggerClass} is not supported by the LoggerWrapper!");
        }

        // Check if the class implements PSR-3
        if (!in_array('Psr\Log\LoggerInterface', class_implements($loggerClass))) {
            throw new InvalidArgumentException("{$loggerClass} does not implement PSR-3 LoggerInterface!");
        }

        switch ($loggerClass) {
            default:
                $this->logger = new $loggerClass($logPath, $logLevel, [
                    'extension' => 'log',
                    'prefix' => ''
                ]);
        }
    }
    
    public function log($level, $message, array $context = []) {
        // Check if the level exists in our logger
        if (method_exists($this->logger, $level)) {
            $this->logger->$level($message, $context);
        } else {
            // Fall back to default level
            $this->logger->{self::$fallbackLevel}($message, $context);
        }
    }
    
    public function __call(string $name, array $arguments) {
        // Handle magic methods for logging levels
        if (in_array($name, self::$loggingLevels)) {
            $message = $arguments[0] ?? '';
            $context = $arguments[1] ?? [];
            $this->logger->$name($message, $context);
        } else {
            // Fall back to default level for unknown methods
            $message = $arguments[0] ?? '';
            $context = $arguments[1] ?? [];
            $this->logger->{self::$fallbackLevel}($message, $context);
        }
    }
    
    // Explicit methods for PSR-3 compliance
    public function debug($message, array $context = []) {
        $this->logger->debug($message, $context);
    }
    
    public function info($message, array $context = []) {
        $this->logger->info($message, $context);
    }
    
    public function notice($message, array $context = []) {
        $this->logger->notice($message, $context);
    }
    
    public function warning($message, array $context = []) {
        $this->logger->warning($message, $context);
    }
    
    public function error($message, array $context = []) {
        $this->logger->error($message, $context);
    }
    
    public function critical($message, array $context = []) {
        $this->logger->critical($message, $context);
    }
    
    public function alert($message, array $context = []) {
        $this->logger->alert($message, $context);
    }
    
    public function emergency($message, array $context = []) {
        $this->logger->emergency($message, $context);
    }
}