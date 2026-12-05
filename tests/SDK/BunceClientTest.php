<?php

declare(strict_types=1);

namespace trybunce\Bunce\Tests\SDK;

use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;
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

    /**
     * @return array<string, array{string, string}>
     */
    public static function invalidBaseUrlProvider(): array
    {
        $notHttps = 'The Bunce base URL must use https (plain http is only allowed for localhost).';
        $notValid = 'The Bunce base URL is not a valid URL.';

        return [
            'http' => ['http://x.test/v1', $notHttps],
            'http on a lookalike host' => ['http://localhost.example.test/v1', $notHttps],
            'ftp' => ['ftp://x.test/v1', $notHttps],
            'no scheme' => ['x.test/v1', $notValid],
            'scheme-relative' => ['//x.test/v1', $notValid],
            'empty string' => ['', $notValid],
            'slashes only' => ['///', $notValid],
            'no host' => ['https:///v1', $notValid],
            'unparseable' => ['http://:80', $notValid],
        ];
    }

    #[DataProvider('invalidBaseUrlProvider')]
    public function testRequiresHttpsForTheBaseUrl(string $baseUrl, string $message): void
    {
        try {
            self::client(['baseUrl' => $baseUrl]);
            self::fail('Expected a BunceConfigurationException.');
        } catch (BunceConfigurationException $exception) {
            self::assertSame($message, $exception->getMessage());
            self::assertStringNotContainsString('sk_test_secret', $exception->getMessage());
        }
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function allowedBaseUrlProvider(): array
    {
        return [
            'https' => ['https://x.test', 'https://x.test/v1'],
            'uppercase https' => ['HTTPS://x.test/v1', 'HTTPS://x.test/v1'],
            'http localhost' => ['http://localhost:8080', 'http://localhost:8080/v1'],
            'http uppercase localhost' => ['http://LOCALHOST/v1', 'http://LOCALHOST/v1'],
            'http 127.0.0.1' => ['http://127.0.0.1:9000/v1', 'http://127.0.0.1:9000/v1'],
            'http ipv6 loopback' => ['http://[::1]:3000', 'http://[::1]:3000/v1'],
        ];
    }

    #[DataProvider('allowedBaseUrlProvider')]
    public function testAllowsHttpsAndHttpOnLoopbackHosts(string $baseUrl, string $expected): void
    {
        self::assertSame($expected, self::client(['baseUrl' => $baseUrl])->getBaseUrl());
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

    public function testSendsGetRequestsThroughTheHandler(): void
    {
        /** @var list<RequestInterface> $requests */
        $requests = [];
        $stack = HandlerStack::create(new MockHandler([new Response(200, [], '{}')]));
        $stack->push(Middleware::mapRequest(static function (RequestInterface $request) use (&$requests): RequestInterface {
            $requests[] = $request;

            return $request;
        }));

        self::client(['handler' => $stack])->get('/customers');

        self::assertSame(
            ['GET https://api.bunce.so/v1/customers'],
            array_map(
                static fn (RequestInterface $request): string => $request->getMethod() . ' ' . $request->getUri(),
                $requests
            )
        );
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
