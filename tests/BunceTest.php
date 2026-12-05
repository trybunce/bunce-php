<?php

declare(strict_types=1);

namespace trybunce\Bunce\Tests;

use PHPUnit\Framework\TestCase;
use trybunce\Bunce\Bunce;
use trybunce\Bunce\Exceptions\BunceConfigurationException;
use trybunce\Bunce\Versions\BunceAPIV1;

final class BunceTest extends TestCase
{
    public function testExposesTheV1Api(): void
    {
        $bunce = new Bunce(['authentication' => ['secretKey' => 'sk_test_secret']]);

        self::assertInstanceOf(BunceAPIV1::class, $bunce->V1);
        self::assertSame($bunce->V1, $bunce->V1);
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
            'authentication' => ['secretKey' => 'sk_test_secret'],
            'clientOptions' => ['baseUrl' => 'http://x.test'],
        ]);
    }
}
