<?php

declare(strict_types=1);

namespace trybunce\Bunce\Tests\SDK;

use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Exception\ResponseTimeoutException;
use GuzzleHttp\Exception\TransferException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use JsonException;
use PHPUnit\Framework\Attributes\DataProvider;
use Psr\Http\Message\ResponseInterface;
use ReflectionClass;
use trybunce\Bunce\Exceptions\BunceConfigurationException;
use trybunce\Bunce\Exceptions\BunceException;
use trybunce\Bunce\Exceptions\BunceInvalidArgumentException;
use trybunce\Bunce\Exceptions\BunceTransportException;
use trybunce\Bunce\SDK\BunceClient;
use trybunce\Bunce\Tests\TestCase;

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

    public function testRejectsSecretKeysWithControlCharacters(): void
    {
        // Built here, not in a data provider: provider data and test arguments would show up in the trace.
        $secretKeys = [self::SECRET_KEY . "\n", "sk\rx", self::SECRET_KEY . "\0", "sk_test\tsecret", self::SECRET_KEY . "\x7F"];
        $previous = ini_set('zend.exception_ignore_args', '0');

        try {
            foreach ($secretKeys as $secretKey) {
                try {
                    new BunceClient(['authentication' => ['secretKey' => $secretKey]]);
                    self::fail('Expected a BunceConfigurationException.');
                } catch (BunceConfigurationException $exception) {
                    self::assertSame('The Bunce secret key must not contain control characters.', $exception->getMessage());
                    self::assertStringNotContainsString($secretKey, print_r($exception, true));
                    self::assertStringNotContainsString('sk_test', print_r($exception, true));
                }
            }
        } finally {
            ini_set('zend.exception_ignore_args', $previous === false ? '1' : $previous);
        }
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
            self::assertStringNotContainsString(self::SECRET_KEY, $exception->getMessage());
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
            'authentication' => ['secretKey' => self::SECRET_KEY],
            'clientOptions' => ['baseUrl' => 8080],
        ]);
    }

    public function testSendsGetRequestsThroughTheHandler(): void
    {
        $this->clientWith([new Response(200, [], '{}')])->get('/customers');

        self::assertCount(1, $this->requests());
        self::assertSame('GET', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/customers', (string) $this->lastRequest()->getUri());
    }

    public function testSendsTheSecretKeyInTheXAuthorizationHeader(): void
    {
        $this->clientWith([new Response(200, [], '{}')])->get('/customers');

        self::assertSame(['sk_test_secret'], $this->lastRequest()->getHeader('X-Authorization'));
        self::assertFalse($this->lastRequest()->hasHeader('Authorization'));
    }

    public function testSendsJsonAcceptAndContentTypeHeaders(): void
    {
        $this->clientWith([new Response(200, [], '{}')])->get('/customers');

        self::assertSame(['application/json'], $this->lastRequest()->getHeader('Accept'));
        self::assertSame(['application/json'], $this->lastRequest()->getHeader('Content-Type'));
    }

    public function testSendsABunceUserAgent(): void
    {
        $this->clientWith([new Response(200, [], '{}')])->get('/customers');

        self::assertSame(['bunce-php/0.1.0 php/' . PHP_VERSION], $this->lastRequest()->getHeader('User-Agent'));
    }

    public function testSetsDefaultTimeouts(): void
    {
        $this->clientWith([new Response(200, [], '{}')])->get('/customers');

        self::assertSame(30, $this->lastOptions()['timeout']);
        self::assertSame(10, $this->lastOptions()['connect_timeout']);
    }

    public function testAcceptsCustomTimeouts(): void
    {
        $this->clientWith([new Response(200, [], '{}')], ['timeout' => 5, 'connectTimeout' => 2.5])->get('/customers');

        self::assertSame(5, $this->lastOptions()['timeout']);
        self::assertSame(2.5, $this->lastOptions()['connect_timeout']);
    }

    public function testKeepsTheDefaultForATimeoutThatIsNotSet(): void
    {
        $this->clientWith([new Response(200, [], '{}')], ['timeout' => 5.5])->get('/customers');

        self::assertSame(5.5, $this->lastOptions()['timeout']);
        self::assertSame(10, $this->lastOptions()['connect_timeout']);
    }

    public function testSendsQueryParametersWithGetRequests(): void
    {
        $this->clientWith([new Response(200, [], '{}')])->get('/customers', ['per_page' => 10, 'cursor' => 'abc']);

        self::assertSame('https://api.bunce.so/v1/customers?per_page=10&cursor=abc', (string) $this->lastRequest()->getUri());
    }

    public function testDropsNullQueryParameters(): void
    {
        $client = $this->clientWith([new Response(200, [], '{}'), new Response(200, [], '{}')]);

        $client->get('/customers', ['per_page' => 10, 'cursor' => null, 'search' => null]);
        self::assertSame('https://api.bunce.so/v1/customers?per_page=10', (string) $this->lastRequest()->getUri());

        $client->get('/customers', ['cursor' => null]);
        self::assertSame('https://api.bunce.so/v1/customers', (string) $this->lastRequest()->getUri());
    }

    public function testSendsNoQueryStringForAnEmptyQuery(): void
    {
        $client = $this->clientWith([new Response(200, [], '{}'), new Response(200, [], '{}')]);

        $client->get('/customers');
        self::assertSame('https://api.bunce.so/v1/customers', (string) $this->lastRequest()->getUri());

        $client->get('/segments', []);
        self::assertSame('https://api.bunce.so/v1/segments', (string) $this->lastRequest()->getUri());
    }

    public function testSendsListQueryParametersAsArrays(): void
    {
        $this->clientWith([new Response(200, [], '{}')])->get('/broadcasts/logs', ['statuses' => ['sent', 'opened']]);

        self::assertSame(
            'statuses%5B0%5D=sent&statuses%5B1%5D=opened',
            $this->lastRequest()->getUri()->getQuery()
        );
        self::assertSame(
            'https://api.bunce.so/v1/broadcasts/logs?statuses%5B0%5D=sent&statuses%5B1%5D=opened',
            (string) $this->lastRequest()->getUri()
        );
    }

    public function testEncodesQueryParameterValues(): void
    {
        $this->clientWith([new Response(200, [], '{}')])->get('/customers', ['search' => 'a b&c=d']);

        self::assertSame('https://api.bunce.so/v1/customers?search=a%20b%26c%3Dd', (string) $this->lastRequest()->getUri());
    }

    public function testSendsPostRequestsWithAJsonBody(): void
    {
        $this->clientWith([new Response(200, [], '{}')])->post('/customers', [
            'email' => 'ada@example.test',
            'attributes' => ['plan' => 'pro', 'seats' => 3],
        ]);

        self::assertSame('POST', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/customers', (string) $this->lastRequest()->getUri());
        self::assertSame(
            '{"email":"ada@example.test","attributes":{"plan":"pro","seats":3}}',
            (string) $this->lastRequest()->getBody()
        );
        self::assertSame(['application/json'], $this->lastRequest()->getHeader('Content-Type'));
    }

    public function testSendsAnEmptyJsonObjectForAnEmptyPayload(): void
    {
        $this->clientWith([new Response(200, [], '{}')])->post('/customers/segments');

        self::assertSame('{}', (string) $this->lastRequest()->getBody());
        self::assertSame(['application/json'], $this->lastRequest()->getHeader('Content-Type'));
    }

    public function testSendsPutRequests(): void
    {
        $client = $this->clientWith([new Response(200, [], '{}'), new Response(200, [], '{}')]);

        $client->put('/customers/0000', ['name' => 'Ada']);

        self::assertSame('PUT', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/customers/0000', (string) $this->lastRequest()->getUri());
        self::assertSame('{"name":"Ada"}', (string) $this->lastRequest()->getBody());

        $client->put('/customers/0000');

        self::assertSame('{}', (string) $this->lastRequest()->getBody());
    }

    public function testSendsPatchRequests(): void
    {
        $client = $this->clientWith([new Response(200, [], '{}'), new Response(200, [], '{}')]);

        $client->patch('/customers/0000', ['name' => 'Ada']);

        self::assertSame('PATCH', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/customers/0000', (string) $this->lastRequest()->getUri());
        self::assertSame('{"name":"Ada"}', (string) $this->lastRequest()->getBody());

        $client->patch('/customers/0000');

        self::assertSame('{}', (string) $this->lastRequest()->getBody());
    }

    public function testSendsDeleteRequestsWithoutABody(): void
    {
        $this->clientWith([new Response(200, [], '{}')])->delete('/customers/0000');

        self::assertSame('DELETE', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/customers/0000', (string) $this->lastRequest()->getUri());
        self::assertSame('', (string) $this->lastRequest()->getBody());
    }

    public function testSendsAJsonBodyWithDeleteRequests(): void
    {
        $this->clientWith([new Response(200, [], '{}')])->delete('/customers', ['ids' => ['0000', '0001']]);

        self::assertSame('DELETE', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/customers', (string) $this->lastRequest()->getUri());
        self::assertSame('{"ids":["0000","0001"]}', (string) $this->lastRequest()->getBody());
    }

    public function testSendsNoBodyWithDeleteRequestsForAnEmptyPayload(): void
    {
        $this->clientWith([new Response(200, [], '{}')])->delete('/customers', []);

        self::assertSame('', (string) $this->lastRequest()->getBody());
    }

    public function testDecodesTheJsonResponseEnvelope(): void
    {
        $envelope = [
            'success' => true,
            'message' => 'Customer fetched',
            'data' => ['id' => '0000', 'attributes' => ['plan' => 'pro']],
            'meta' => ['has_next_page' => false, 'per_page' => 10],
        ];

        $client = $this->clientWith(array_fill(0, 5, $this->jsonResponse($envelope)));

        self::assertSame($envelope, $client->get('/customers/0000'));
        self::assertSame($envelope, $client->post('/customers'));
        self::assertSame($envelope, $client->put('/customers/0000'));
        self::assertSame($envelope, $client->patch('/customers/0000'));
        self::assertSame($envelope, $client->delete('/customers/0000'));
    }

    public function testReturnsAnEmptyArrayForAnEmptyResponseBody(): void
    {
        $client = $this->clientWith([
            new Response(200, [], ''),
            new Response(204),
            new Response(200, [], " \n"),
        ]);

        self::assertSame([], $client->get('/customers/0000'));
        self::assertSame([], $client->delete('/customers/0000'));
        self::assertSame([], $client->get('/segments'));
    }

    /**
     * @return array<string, array{string}>
     */
    public static function invalidJsonProvider(): array
    {
        return [
            'html page' => ['<html><body>Bad Gateway</body></html>'],
            'truncated object' => ['{"success": true, "data":'],
            'plain text' => ['not json'],
            'single quotes' => ["{'success': true}"],
        ];
    }

    #[DataProvider('invalidJsonProvider')]
    public function testRejectsASuccessResponseThatIsNotValidJson(string $body): void
    {
        $client = $this->clientWith([new Response(200, [], $body)]);

        try {
            $client->get('/customers/0000');
            self::fail('Expected a BunceException.');
        } catch (BunceException $exception) {
            self::assertSame(BunceException::class, $exception::class);
            self::assertSame('The Bunce API returned a response that is not valid JSON.', $exception->getMessage());
            self::assertInstanceOf(JsonException::class, $exception->getPrevious());
        }
    }

    public function testDoesNotFollowRedirectsWithTheSecretKey(): void
    {
        $client = $this->clientWith([
            new Response(302, ['Location' => 'https://other.example/collect'], '{}'),
            new Response(200, [], '{}'),
        ]);

        try {
            $client->get('/customers');
            self::fail('Expected a BunceException.');
        } catch (BunceException $exception) {
            self::assertSame('The Bunce API returned an unexpected redirect (HTTP 302).', $exception->getMessage());
            self::assertStringNotContainsString(self::SECRET_KEY, $exception->getMessage());
            self::assertCount(1, $this->requests());
            self::assertSame('api.bunce.so', $this->lastRequest()->getUri()->getHost());
        }
    }

    public function testWrapsAConnectionFailureInATransportException(): void
    {
        $request = new Request('GET', 'https://api.bunce.so/v1/customers', ['X-Authorization' => self::SECRET_KEY]);
        $client = $this->clientWith([new ConnectException('cURL error 7: Failed to connect to api.bunce.so', $request)]);

        try {
            $client->get('/customers');
            self::fail('Expected a BunceTransportException.');
        } catch (BunceTransportException $exception) {
            self::assertSame('The Bunce API request failed before a complete response was received.', $exception->getMessage());
            self::assertCount(1, $this->requests());
        }
    }

    public function testKeepsTheSecretKeyOutOfTheTransportException(): void
    {
        $request = new Request('GET', 'https://api.bunce.so/v1/customers', ['X-Authorization' => self::SECRET_KEY]);
        // No history middleware here: it would keep the request, and the PHPUnit trace frames hold this test object.
        $client = self::client(['handler' => HandlerStack::create(
            new MockHandler([new ConnectException('cURL error 28: Connection timed out', $request)])
        )]);

        try {
            $client->get('/customers');
            self::fail('Expected a BunceTransportException.');
        } catch (BunceTransportException $exception) {
            self::assertStringNotContainsString(self::SECRET_KEY, $exception->getMessage());
            self::assertStringNotContainsString(self::SECRET_KEY, print_r($exception, true));
            self::assertStringNotContainsString(self::SECRET_KEY, $exception->getTraceAsString());

            $previous = $exception->getPrevious();

            self::assertInstanceOf(\RuntimeException::class, $previous);
            self::assertNotInstanceOf(TransferException::class, $previous);
            self::assertSame(ConnectException::class . ': cURL error 28: Connection timed out', $previous->getMessage());
            self::assertStringNotContainsString(self::SECRET_KEY, print_r($previous, true));
        }
    }

    public function testWrapsATransferFailureWithoutAResponse(): void
    {
        $request = new Request('GET', 'https://api.bunce.so/v1/customers', ['X-Authorization' => self::SECRET_KEY]);
        $client = $this->clientWith([new RequestException('cURL error 56: Recv failure', $request)]);

        $this->expectException(BunceTransportException::class);

        $client->get('/customers');
    }

    public function testWrapsATransferFailureThatCarriesAResponse(): void
    {
        $request = new Request('GET', 'https://api.bunce.so/v1/customers', ['X-Authorization' => self::SECRET_KEY]);
        $response = new Response(200, [], '{"success":');

        if (class_exists(ResponseTimeoutException::class)) {
            // Guzzle 8: the body read timed out after the headers arrived.
            $cause = new ResponseTimeoutException('cURL error 28: Operation timed out', $request, $response);
        } else {
            // Guzzle 7: the cURL factory passes the response into its RequestException.
            $cause = (new ReflectionClass(RequestException::class))
                ->newInstance('cURL error 28: Operation timed out', $request, $response);
        }

        $client = self::client(['handler' => HandlerStack::create(new MockHandler([$cause]))]);

        try {
            $client->get('/customers');
            self::fail('Expected a BunceTransportException.');
        } catch (BunceTransportException $exception) {
            self::assertStringNotContainsString(self::SECRET_KEY, $exception->getMessage());
            self::assertStringNotContainsString(self::SECRET_KEY, print_r($exception, true));

            $previous = $exception->getPrevious();

            self::assertNotNull($previous);
            self::assertSame(\RuntimeException::class, $previous::class);
            self::assertSame($cause::class . ': cURL error 28: Operation timed out', $previous->getMessage());
            self::assertNull($previous->getPrevious());
        }
    }

    public function testRejectsBaseUrlsWithUserInfoQueryOrFragment(): void
    {
        foreach (['https://user:pass@example.test', 'https://example.test?key=value', 'https://example.test#fragment'] as $baseUrl) {
            try {
                self::client(['baseUrl' => $baseUrl]);
                self::fail('Expected a BunceConfigurationException.');
            } catch (BunceConfigurationException $exception) {
                self::assertStringNotContainsString('user:pass', $exception->getMessage());
            }
        }
    }

    public function testRedactsTheSecretFromDebugOutput(): void
    {
        $client = $this->clientWith([]);
        self::assertStringNotContainsString(self::SECRET_KEY, print_r($client, true));
        ob_start();
        var_dump($client);
        $output = (string) ob_get_clean();
        self::assertStringNotContainsString(self::SECRET_KEY, $output);
        self::assertSame(['baseUrl' => 'https://api.bunce.so/v1', 'secretKey' => '[redacted]'], $client->__debugInfo());
    }

    public function testKeepsTheSecretOutOfArrayCastsAndVarExport(): void
    {
        $client = $this->clientWith([]);

        self::assertStringNotContainsString(self::SECRET_KEY, print_r((array) $client, true));
        self::assertStringNotContainsString(self::SECRET_KEY, var_export($client, true));
    }

    public function testKeepsTheSecretOutOfSerializedOutput(): void
    {
        $client = $this->clientWith([]);

        try {
            self::assertStringNotContainsString(self::SECRET_KEY, serialize($client));
        } catch (\Exception $exception) {
            self::assertStringNotContainsString(self::SECRET_KEY, $exception->getMessage());
        }
    }

    public function testStillSendsTheSecretKeyAfterRedaction(): void
    {
        $client = $this->clientWith([new Response(200, [], '{}')]);

        $client->get('/customers');

        self::assertSame(self::SECRET_KEY, $this->lastRequest()->getHeaderLine('X-Authorization'));
    }

    public function testDataReturnsTheDataOfTheEnvelope(): void
    {
        self::assertSame(['id' => '1'], BunceClient::data(['success' => true, 'data' => ['id' => '1']]));
        self::assertSame([['id' => '1']], BunceClient::data(['success' => true, 'data' => [['id' => '1']]]));
        self::assertSame([], BunceClient::data(['success' => true, 'data' => []]));
    }

    /**
     * @return array<string, array{array<string, mixed>, string}>
     */
    public static function envelopeWithoutDataProvider(): array
    {
        $noData = 'The Bunce API response has no data.';

        return [
            'missing data' => [['success' => true], $noData],
            'null data' => [['success' => true, 'data' => null], $noData],
            'true data' => [['success' => true, 'data' => true], $noData],
            'string data' => [['success' => true, 'data' => 'ok'], $noData],
            'integer data' => [['success' => true, 'data' => 1], $noData],
            'empty envelope' => [[], $noData],
            'empty message' => [['success' => true, 'message' => ''], $noData],
            'message that is not a string' => [['success' => true, 'message' => ['x']], $noData],
            'message' => [['success' => true, 'message' => 'Customer not found'], 'Customer not found'],
        ];
    }

    /**
     * @param array<string, mixed> $envelope
     */
    #[DataProvider('envelopeWithoutDataProvider')]
    public function testDataRejectsAnEnvelopeWithoutArrayData(array $envelope, string $message): void
    {
        try {
            BunceClient::data($envelope);
            self::fail('Expected a BunceException.');
        } catch (BunceException $exception) {
            self::assertSame(BunceException::class, $exception::class);
            self::assertSame($message, $exception->getMessage());
        }
    }

    public function testEncodesPathSegments(): void
    {
        self::assertSame('a%20b%40c', BunceClient::pathSegment('a b@c', 'customer ID'));
    }

    public function testRejectsEmptyPathSegments(): void
    {
        foreach (['', '  '] as $value) {
            try {
                BunceClient::pathSegment($value, 'customer ID');
                self::fail('Expected a BunceInvalidArgumentException.');
            } catch (BunceInvalidArgumentException $exception) {
                self::assertSame('The customer ID must not be empty.', $exception->getMessage());
            }
        }
    }

    public function testRejectsDotPathSegments(): void
    {
        foreach (['.', '..'] as $value) {
            try {
                BunceClient::pathSegment($value, 'customer ID');
                self::fail('Expected a BunceInvalidArgumentException.');
            } catch (BunceInvalidArgumentException $exception) {
                self::assertStringContainsString('customer ID', $exception->getMessage());
            }
        }
    }

    public function testRejectsPathSegmentsContainingSlash(): void
    {
        $this->expectException(BunceInvalidArgumentException::class);
        BunceClient::pathSegment('a/b', 'customer ID');
    }

    public function testRejectsJsonResponsesThatAreNotObjects(): void
    {
        foreach (['true', '"ok"', '[]', 'null'] as $body) {
            $client = $this->clientWith([new Response(200, [], $body)]);
            try {
                $client->get('/customers');
                self::fail('Expected a BunceException.');
            } catch (BunceException $exception) {
                self::assertSame('The Bunce API returned a response that is not a JSON object.', $exception->getMessage());
            }
        }
    }

    /**
     * @return array<string, array{array<string, mixed>, string}>
     */
    public static function invalidTimeoutProvider(): array
    {
        $timeout = 'The Bunce timeout must be a number greater than zero.';
        $connectTimeout = 'The Bunce connect timeout must be a number greater than zero.';

        return [
            'zero timeout' => [['timeout' => 0], $timeout],
            'negative timeout' => [['timeout' => -1], $timeout],
            'negative float timeout' => [['timeout' => -0.5], $timeout],
            'not a number timeout' => [['timeout' => NAN], $timeout],
            'string timeout' => [['timeout' => '10'], $timeout],
            'zero connect timeout' => [['connectTimeout' => 0], $connectTimeout],
            'negative connect timeout' => [['connectTimeout' => -2], $connectTimeout],
            'zero float connect timeout' => [['connectTimeout' => 0.0], $connectTimeout],
            'string connect timeout' => [['connectTimeout' => 'fast'], $connectTimeout],
        ];
    }

    /**
     * @param array<string, mixed> $clientOptions
     */
    #[DataProvider('invalidTimeoutProvider')]
    public function testRejectsTimeoutsThatAreNotPositiveNumbers(array $clientOptions, string $message): void
    {
        $this->expectException(BunceConfigurationException::class);
        $this->expectExceptionMessage($message);

        self::clientFromInvalidOptions([
            'authentication' => ['secretKey' => self::SECRET_KEY],
            'clientOptions' => $clientOptions,
        ]);
    }

    /**
     * The Guzzle options of the last request the client sent.
     *
     * @return array<array-key, mixed>
     */
    private function lastOptions(): array
    {
        $entries = $this->history->getArrayCopy();
        $key = array_key_last($entries);

        self::assertNotNull($key, 'The client has not sent a request.');

        return $entries[$key]['options'];
    }

    /**
     * @param ClientOptions $clientOptions
     */
    private static function client(array $clientOptions = []): BunceClient
    {
        return new BunceClient([
            'authentication' => ['secretKey' => self::SECRET_KEY],
            'clientOptions' => $clientOptions,
        ]);
    }

    /**
     * A client that answers with the given responses and records its requests.
     *
     * @param list<ResponseInterface|\Throwable> $responses
     * @param array{baseUrl?: string, timeout?: int|float, connectTimeout?: int|float} $clientOptions
     */
    private function clientWith(array $responses, array $clientOptions = []): BunceClient
    {
        return self::client([...$clientOptions, 'handler' => $this->handlerStack($responses)]);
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
