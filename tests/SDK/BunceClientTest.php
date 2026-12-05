<?php

declare(strict_types=1);

namespace trybunce\Bunce\Tests\SDK;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use trybunce\Bunce\Exceptions\BunceConfigurationException;
use trybunce\Bunce\SDK\BunceClient;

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
