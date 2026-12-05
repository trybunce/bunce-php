<?php

declare(strict_types=1);

namespace Bunce\Tests;

use Bunce\Bunce;
use Bunce\Exceptions\BunceConfigurationException;
use Bunce\SDK\Attributes\BunceAttributes;
use Bunce\SDK\Broadcasts\BunceBroadcasts;
use Bunce\SDK\Customers\BunceCustomers;
use Bunce\SDK\Events\BunceEvents;
use Bunce\SDK\Messaging\BunceMessaging;
use Bunce\SDK\Segments\BunceSegments;
use PHPUnit\Framework\Attributes\DataProvider;

final class BunceTest extends TestCase
{
    /**
     * @return array<string, array{string, class-string}>
     */
    public static function resourceProvider(): array
    {
        return [
            'Customers' => ['Customers', BunceCustomers::class],
            'Events' => ['Events', BunceEvents::class],
            'Messaging' => ['Messaging', BunceMessaging::class],
            'Segments' => ['Segments', BunceSegments::class],
            'Attributes' => ['Attributes', BunceAttributes::class],
            'Broadcasts' => ['Broadcasts', BunceBroadcasts::class],
        ];
    }

    /**
     * @param class-string $class
     */
    #[DataProvider('resourceProvider')]
    public function testExposesResourcesDirectly(string $name, string $class): void
    {
        $bunce = $this->bunce([]);

        self::assertInstanceOf($class, $bunce->__get($name));
        self::assertSame($bunce->__get($name), $bunce->__get($name));
    }

    public function testDoesNotExposeTheVersionContainer(): void
    {
        self::assertNull($this->bunce([])->__get('V1'));
    }

    public function testUnknownPropertiesReturnNull(): void
    {
        $bunce = $this->bunce([]);

        self::assertNull($bunce->__get('V2'));
        self::assertNull($bunce->__get('Nope'));
    }

    public function testRedactsTheSecretFromDebugOutput(): void
    {
        $bunce = $this->bunce([]);
        self::assertNotNull($bunce->__get('Customers'));
        self::assertStringNotContainsString(self::SECRET_KEY, print_r($bunce, true));
        ob_start();
        var_dump($bunce);
        self::assertStringNotContainsString(self::SECRET_KEY, (string) ob_get_clean());
    }

    public function testKeepsTheSecretOutOfVarExport(): void
    {
        $bunce = $this->bunce([]);

        self::assertNotNull($bunce->__get('Customers'));
        self::assertStringNotContainsString(self::SECRET_KEY, var_export($bunce, true));
    }

    public function testExposesTheSdkVersion(): void
    {
        self::assertSame('0.1.0', Bunce::VERSION);
    }

    public function testRequiresASecretKey(): void
    {
        $this->expectException(BunceConfigurationException::class);
        $this->expectExceptionMessage('The Bunce client was created without a secret key.');

        new Bunce(['authentication' => ['secretKey' => '']]);
    }

    public function testPassesClientOptionsToTheClient(): void
    {
        $this->expectException(BunceConfigurationException::class);
        $this->expectExceptionMessage('The Bunce base URL must use https (plain http is only allowed for localhost).');

        new Bunce([
            'authentication' => ['secretKey' => self::SECRET_KEY],
            'clientOptions' => ['baseUrl' => 'http://x.test'],
        ]);
    }

    public function testKeepsTheSecretKeyOutOfStackTraces(): void
    {
        $previous = ini_set('zend.exception_ignore_args', '0');

        try {
            new Bunce([
                'authentication' => ['secretKey' => self::SECRET_KEY],
                'clientOptions' => ['baseUrl' => 'http://x.test'],
            ]);
            self::fail('Expected a BunceConfigurationException.');
        } catch (BunceConfigurationException $exception) {
            self::assertStringNotContainsString(self::SECRET_KEY, print_r($exception, true));
        } finally {
            ini_set('zend.exception_ignore_args', $previous === false ? '1' : $previous);
        }
    }
}
