<?php

declare(strict_types=1);

namespace trybunce\Bunce\Tests;

use trybunce\Bunce\Bunce;
use trybunce\Bunce\Exceptions\BunceConfigurationException;
use trybunce\Bunce\Versions\BunceAPIV1;

final class BunceTest extends TestCase
{
    public function testExposesTheV1Api(): void
    {
        $bunce = $this->bunce([]);

        self::assertInstanceOf(BunceAPIV1::class, $bunce->V1);
        self::assertSame($bunce->V1, $bunce->V1);
    }

    public function testUnknownPropertiesReturnNull(): void
    {
        $bunce = $this->bunce([]);

        self::assertNull($bunce->__get('V2'));
        self::assertNull($bunce->V1->__get('Nope'));
    }

    public function testRedactsTheSecretFromDebugOutput(): void
    {
        $bunce = $this->bunce([]);
        self::assertNotNull($bunce->V1->__get('Customers'));
        self::assertStringNotContainsString(self::SECRET_KEY, print_r($bunce, true));
        ob_start();
        var_dump($bunce);
        self::assertStringNotContainsString(self::SECRET_KEY, (string) ob_get_clean());
    }

    public function testKeepsTheSecretOutOfVarExport(): void
    {
        $bunce = $this->bunce([]);

        self::assertStringNotContainsString(self::SECRET_KEY, var_export($bunce, true));
        self::assertStringNotContainsString(self::SECRET_KEY, var_export($bunce->V1, true));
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
