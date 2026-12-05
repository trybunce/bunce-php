<?php

declare(strict_types=1);

namespace trybunce\Bunce\Tests\SDK;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use trybunce\Bunce\Exceptions\BunceConfigurationException;
use trybunce\Bunce\SDK\BunceClient;

/**
 * @phpstan-type ClientOptions array{
 *     baseUrl?: string,
 *     timeout?: int|float,
 *     connectTimeout?: int|float,
 *     handler?: callable
 * }
 */
final class BunceClientTest extends TestCase
{
    /**
     * @return array<string, array{array<mixed>}>
     */
    public static function invalidSecretKeyProvider(): array
    {
        return [
            'no authentication' => [[]],
            'no secret key' => [['authentication' => []]],
            'empty string' => [['authentication' => ['secretKey' => '']]],
            'spaces only' => [['authentication' => ['secretKey' => '   ']]],
            'whitespace characters only' => [['authentication' => ['secretKey' => " \t\r\n"]]],
            'null' => [['authentication' => ['secretKey' => null]]],
            'integer' => [['authentication' => ['secretKey' => 123]]],
            'array' => [['authentication' => ['secretKey' => ['sk_test_secret']]]],
        ];
    }

    /**
     * @param array<mixed> $options
     */
    #[DataProvider('invalidSecretKeyProvider')]
    public function testRequiresASecretKey(array $options): void
    {
        $this->expectException(BunceConfigurationException::class);
        $this->expectExceptionMessage('The Bunce client was created without a secret key.');

        self::clientFromInvalidOptions($options);
    }

    public function testUsesTheV1ApiByDefault(): void
    {
        self::assertSame('https://api.bunce.so/v1', self::client()->getBaseUrl());
        self::assertSame('https://api.bunce.so/v1', BunceClient::DEFAULT_BASE_URL);
    }

    public function testAcceptsACustomBaseUrl(): void
    {
        $client = self::client(['baseUrl' => 'https://sandbox.example.test/v1']);

        self::assertSame('https://sandbox.example.test/v1', $client->getBaseUrl());
    }

    public function testStripsTrailingSlashesFromTheBaseUrl(): void
    {
        self::assertSame('https://x.test/v1', self::client(['baseUrl' => 'https://x.test/v1/'])->getBaseUrl());
        self::assertSame('https://x.test/v1', self::client(['baseUrl' => 'https://x.test/v1///'])->getBaseUrl());
    }

    public function testAppendsV1WhenTheBaseUrlHasNoVersion(): void
    {
        self::assertSame('https://x.test/v1', self::client(['baseUrl' => 'https://x.test'])->getBaseUrl());
        self::assertSame('https://x.test/v1', self::client(['baseUrl' => 'https://x.test/'])->getBaseUrl());
        self::assertSame('https://x.test/api/v1', self::client(['baseUrl' => 'https://x.test/api'])->getBaseUrl());
    }

    public function testKeepsAVersionedBaseUrlUnchanged(): void
    {
        self::assertSame('https://x.test/v2', self::client(['baseUrl' => 'https://x.test/v2'])->getBaseUrl());
        self::assertSame('https://x.test/api/v10', self::client(['baseUrl' => 'https://x.test/api/v10/'])->getBaseUrl());
    }

    public function testRejectsABaseUrlThatIsNotAString(): void
    {
        $this->expectException(BunceConfigurationException::class);
        $this->expectExceptionMessage('The Bunce base URL must be a string.');

        self::clientFromInvalidOptions([
            'authentication' => ['secretKey' => 'sk_test_secret'],
            'clientOptions' => ['baseUrl' => 8080],
        ]);
    }

    /**
     * @param ClientOptions $clientOptions
     */
    private static function client(array $clientOptions = []): BunceClient
    {
        return new BunceClient([
            'authentication' => ['secretKey' => 'sk_test_secret'],
            'clientOptions' => $clientOptions,
        ]);
    }

    /**
     * Builds a client from options that break the documented shape on purpose.
     *
     * @param array<mixed> $options
     */
    private static function clientFromInvalidOptions(array $options): BunceClient
    {
        return (new ReflectionClass(BunceClient::class))->newInstance($options);
    }
}
