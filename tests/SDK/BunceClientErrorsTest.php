<?php

declare(strict_types=1);

namespace trybunce\Bunce\Tests\SDK;

use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\DataProvider;
use Psr\Http\Message\ResponseInterface;
use trybunce\Bunce\Exceptions\BunceApiException;
use trybunce\Bunce\Exceptions\BunceAuthenticationException;
use trybunce\Bunce\Exceptions\BunceBadRequestException;
use trybunce\Bunce\Exceptions\BunceNotFoundException;
use trybunce\Bunce\Exceptions\BunceRateLimitException;
use trybunce\Bunce\Exceptions\BunceServerException;
use trybunce\Bunce\Exceptions\BunceValidationException;
use trybunce\Bunce\SDK\BunceClient;
use trybunce\Bunce\Tests\TestCase;

/**
 * Maps the status code of an error response to a typed exception.
 */
final class BunceClientErrorsTest extends TestCase
{
    /**
     * @return array<string, array{ResponseInterface, class-string<BunceApiException>}>
     */
    public static function errorResponseProvider(): array
    {
        $json = ['Content-Type' => 'application/json'];

        return [
            '400 bad request' => [
                new Response(400, $json, '{"success":false,"message":"Bad request"}'),
                BunceBadRequestException::class,
            ],
            '401 authentication' => [
                new Response(401, $json, '{"success":false,"message":"X-Authorization is required in headers"}'),
                BunceAuthenticationException::class,
            ],
            '404 not found' => [
                new Response(404, $json, '{"success":false,"message":"The requested URL is invalid"}'),
                BunceNotFoundException::class,
            ],
            '405 method not allowed has no dedicated class' => [
                new Response(405, $json, '{"message":"Method Not Allowed"}'),
                BunceApiException::class,
            ],
            '409 conflict has no dedicated class' => [
                new Response(409, $json, '{"success":false,"message":"Conflict"}'),
                BunceApiException::class,
            ],
            '422 validation' => [
                new Response(422, $json, '{"success":false,"message":"Validation failed","errors":{"email":["required"]}}'),
                BunceValidationException::class,
            ],
            '429 rate limit' => [
                new Response(429, $json + ['Retry-After' => '30'], '{"success":false,"message":"Too many requests"}'),
                BunceRateLimitException::class,
            ],
            '500 server' => [
                new Response(500, $json, '{"success":false,"message":"Server error"}'),
                BunceServerException::class,
            ],
            '502 html body from a proxy' => [
                new Response(502, ['Content-Type' => 'text/html'], '<html><body>502 Bad Gateway</body></html>'),
                BunceServerException::class,
            ],
            '503 empty body' => [
                new Response(503),
                BunceServerException::class,
            ],
        ];
    }

    /**
     * @param class-string<BunceApiException> $expected
     */
    #[DataProvider('errorResponseProvider')]
    public function testMapsAnErrorStatusToATypedException(ResponseInterface $response, string $expected): void
    {
        try {
            $this->client($response)->get('/customers');
            self::fail(sprintf('Expected a %s.', $expected));
        } catch (BunceApiException $exception) {
            self::assertSame($expected, $exception::class);
            self::assertSame($response->getStatusCode(), $exception->getStatusCode());
            self::assertSame((string) $response->getBody(), $exception->getRawBody());

            if ($exception instanceof BunceRateLimitException) {
                self::assertSame(30, $exception->getRetryAfter());
            }
        }
    }

    /**
     * @return array<string, array{int}>
     */
    public static function successStatusProvider(): array
    {
        return [
            '200 ok' => [200],
            '201 created' => [201],
        ];
    }

    #[DataProvider('successStatusProvider')]
    public function testThrowsNothingForASuccessStatus(int $status): void
    {
        $envelope = $this->client($this->jsonResponse(['success' => true, 'message' => 'ok', 'data' => []], $status))
            ->get('/customers');

        self::assertTrue($envelope['success']);
    }

    public function testKeepsTheSecretKeyOutOfAnErrorException(): void
    {
        // No history middleware here: the PHPUnit trace frames hold this test object, and the history holds the request.
        $client = new BunceClient([
            'authentication' => ['secretKey' => self::SECRET_KEY],
            'clientOptions' => ['handler' => HandlerStack::create(new MockHandler([
                new Response(400, [], '{"success":false,"message":"Bad request"}'),
            ]))],
        ]);

        try {
            $client->get('/customers');
            self::fail('Expected a BunceBadRequestException.');
        } catch (BunceBadRequestException $exception) {
            self::assertStringNotContainsString(self::SECRET_KEY, $exception->getMessage());
            self::assertStringNotContainsString(self::SECRET_KEY, print_r($exception, true));
        }
    }

    private function client(ResponseInterface $response): BunceClient
    {
        return new BunceClient([
            'authentication' => ['secretKey' => self::SECRET_KEY],
            'clientOptions' => ['handler' => $this->handlerStack([$response])],
        ]);
    }
}
