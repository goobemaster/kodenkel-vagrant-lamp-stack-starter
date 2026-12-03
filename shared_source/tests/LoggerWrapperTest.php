<?php

namespace Tests\Unit\Core;

use PHPUnit\Framework\TestCase;
use app\core\LoggerWrapper;
use InvalidArgumentException;
use Psr\Log\LoggerInterface;
use Katzgrau\KLogger\Logger as KLogger;

class LoggerWrapperTest extends TestCase {
    private static string $LOG_DIR = __DIR__ . '/../writable/logs';

    public function testConstructValidLogger() {
        $logger = new LoggerWrapper(KLogger::class, self::$LOG_DIR);
        $this->assertInstanceOf(LoggerInterface::class, $logger);
    }

    public function testConstructInvalidClass() {
        $this->expectException(InvalidArgumentException::class);
        new LoggerWrapper('NonExistentLoggerClass');
    }

    public function testConstructUnsupportedLogger() {
        $this->expectException(InvalidArgumentException::class);
        new LoggerWrapper(\stdClass::class);
    }

    public function testConstructNonPsr3Logger() {
        $this->expectException(InvalidArgumentException::class);
        new LoggerWrapper(\Exception::class);
    }

    /**
     * Some tests might not require assertions, for example in this case,
     * because we expect the code *not to throw an exception*
     * 
     * However, PHPUnit marks tests as "risky" without assertions.
     * We can squash these notices with $this->expectNotToPerformAssertions();
     */
    public function testLogMethodWithSupportedLevel() {
        $this->expectNotToPerformAssertions();

        $logger = new LoggerWrapper(KLogger::class, self::$LOG_DIR);
        // This should not throw any exceptions
        $logger->log('info', 'Test message');
    }

    public function testLogMethodWithUnsupportedLevel() {
        $this->expectNotToPerformAssertions();

        $logger = new LoggerWrapper(KLogger::class, self::$LOG_DIR);
        // Should fall back to info level without throwing exception
        $logger->log('nonexistent', 'Test message');
    }

    public function testMagicMethods() {
        $this->expectNotToPerformAssertions();

        $logger = new LoggerWrapper(KLogger::class, self::$LOG_DIR);
        // These should work without throwing exceptions
        $logger->debug('Debug message');
        $logger->info('Info message');
        $logger->warning('Warning message');
        $logger->error('Error message');
    }

    public function testMagicMethodWithUnknownLevel() {
        $this->expectNotToPerformAssertions();
        
        $logger = new LoggerWrapper(KLogger::class, self::$LOG_DIR);
        // Unknown method should fall back to info level
        $logger->unknownLevel('Test message');
    }

    public function testExplicitMethods() {
        $this->expectNotToPerformAssertions();

        $logger = new LoggerWrapper(KLogger::class, self::$LOG_DIR);
        // Explicit methods should work
        $logger->debug('Debug message', []);
        $logger->info('Info message', []);
        $logger->notice('Notice message', []);
        $logger->warning('Warning message', []);
        $logger->error('Error message', []);
        $logger->critical('Critical message', []);
        $logger->alert('Alert message', []);
        $logger->emergency('Emergency message', []);
    }
}