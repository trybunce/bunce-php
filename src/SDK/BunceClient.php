<?php

declare(strict_types=1);

namespace trybunce\Bunce\SDK;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Exception\TransferException;
use JsonException;
use Psr\Http\Message\ResponseInterface;
use trybunce\Bunce\Bunce;
use trybunce\Bunce\Exceptions\BunceApiException;
use trybunce\Bunce\Exceptions\BunceAuthenticationException;
use trybunce\Bunce\Exceptions\BunceBadRequestException;
use trybunce\Bunce\Exceptions\BunceConfigurationException;
use trybunce\Bunce\Exceptions\BunceException;
use trybunce\Bunce\Exceptions\BunceInvalidArgumentException;
use trybunce\Bunce\Exceptions\BunceNotFoundException;
use trybunce\Bunce\Exceptions\BunceRateLimitException;
use trybunce\Bunce\Exceptions\BunceServerException;
use trybunce\Bunce\Exceptions\BunceTransportException;
use trybunce\Bunce\Exceptions\BunceValidationException;

class BunceClient
{
    public const DEFAULT_BASE_URL = 'https://api.bunce.so/v1';

    private const DEFAULT_TIMEOUT = 30;

    private const DEFAULT_CONNECT_TIMEOUT = 10;

    /**
     * Wrapped so object dumps (`var_export()`, `(array)` casts, Symfony VarDumper) never show the key.
     */
    private readonly \SensitiveParameterValue $secretKey;

    private readonly string $baseUrl;

    private readonly GuzzleClient $http;

    /**
     * @param array{
     *     authentication: array{secretKey: string},
     *     clientOptions?: array{
     *         baseUrl?: string,
     *         timeout?: int|float,
     *         connectTimeout?: int|float,
     *         handler?: callable
     *     }
     * } $options
     */
    public function __construct(#[\SensitiveParameter] array $options)
    {
        $this->secretKey = new \SensitiveParameterValue(self::readSecretKey($options));

        $clientOptions = self::readClientOptions($options);

        $this->baseUrl = self::readBaseUrl($clientOptions);
        $this->http = new GuzzleClient(self::guzzleConfig($clientOptions));
    }

    public static function pathSegment(string $value, string $label): string
    {
        if (trim($value) === '') {
            throw new BunceInvalidArgumentException(sprintf('The %s must not be empty.', $label));
        }

        if ($value === '.' || $value === '..') {
            throw new BunceInvalidArgumentException(sprintf('The %s must not be a dot segment.', $label));
        }

        if (str_contains($value, '/')) {
            throw new BunceInvalidArgumentException(sprintf('The %s must not contain a slash.', $label));
        }

        return rawurlencode($value);
    }

    /**
     * Reads the `data` of a success envelope for the methods that return an array.
     *
     * A 2xx response without array data throws, so a caller never gets a warning or a TypeError instead.
     *
     * @param array<string, mixed> $envelope
     * @return array<mixed>
     */
    public static function data(array $envelope): array
    {
        $data = $envelope['data'] ?? null;

        if (is_array($data)) {
            return $data;
        }

        $message = $envelope['message'] ?? null;

        throw new BunceException(
            is_string($message) && $message !== '' ? $message : 'The Bunce API response has no data.'
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function __debugInfo(): array
    {
        return ['baseUrl' => $this->baseUrl, 'secretKey' => '[redacted]'];
    }

    public function getBaseUrl(): string
    {
        return $this->baseUrl;
    }

    /**
     * @param array<string, mixed> $query
     * @return array<string, mixed>
     */
    public function get(string $endpoint, array $query = []): array
    {
        return $this->send('GET', $endpoint, ['query' => $query]);
    }

    /**
     * @param array<string, mixed> $payload
     * @return array<string, mixed>
     */
    public function post(string $endpoint, array $payload = []): array
    {
        return $this->send('POST', $endpoint, ['json' => self::jsonBody($payload)]);
    }

    /**
     * @param array<string, mixed> $payload
     * @return array<string, mixed>
     */
    public function put(string $endpoint, array $payload = []): array
    {
        return $this->send('PUT', $endpoint, ['json' => self::jsonBody($payload)]);
    }

    /**
     * @param array<string, mixed> $payload
     * @return array<string, mixed>
     */
    public function patch(string $endpoint, array $payload = []): array
    {
        return $this->send('PATCH', $endpoint, ['json' => self::jsonBody($payload)]);
    }

    /**
     * The body is only sent when the payload is not empty.
     *
     * @param array<string, mixed> $payload
     * @return array<string, mixed>
     */
    public function delete(string $endpoint, array $payload = []): array
    {
        return $this->send('DELETE', $endpoint, $payload === [] ? [] : ['json' => $payload]);
    }

    /**
     * @param array<string, mixed> $options
     * @return array<string, mixed>
     */
    private function send(string $method, string $endpoint, #[\SensitiveParameter] array $options = []): array
    {
        $options['headers'] = [
            'X-Authorization' => $this->secretKey->getValue(),
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
            'User-Agent' => 'bunce-php/' . Bunce::VERSION . ' php/' . PHP_VERSION,
        ];

        try {
            $response = $this->http->request($method, $this->baseUrl . $endpoint, $options);
        } catch (TransferException $exception) {
            throw self::transportFailure($exception::class, $exception->getMessage(), (int) $exception->getCode());
        }

        $status = $response->getStatusCode();

        if ($status >= 300 && $status < 400) {
            throw new BunceException(sprintf('The Bunce API returned an unexpected redirect (HTTP %d).', $status));
        }

        $this->throwIfFailed($response);

        return self::decode($response);
    }

    /**
     * Turns an error response into the matching typed exception.
     *
     * Guzzle no longer throws for 4xx and 5xx (`http_errors` is false), so every response that is not a redirect
     * reaches this method. A 2xx response returns without doing anything. For any other status, pick the exception
     * class for the status code and `throw $class::fromResponse($response)`:
     * 400 BunceBadRequestException, 401 BunceAuthenticationException, 404 BunceNotFoundException,
     * 422 BunceValidationException, 429 BunceRateLimitException, 5xx BunceServerException, and any other
     * error status (405, 409, ...) the base BunceApiException.
     */
    protected function throwIfFailed(ResponseInterface $response): void
    {
        $status = $response->getStatusCode();

        if ($status >= 200 && $status < 300) {
            return;
        }

        $class = match (true) {
            $status === 400 => BunceBadRequestException::class,
            $status === 401 => BunceAuthenticationException::class,
            $status === 404 => BunceNotFoundException::class,
            $status === 422 => BunceValidationException::class,
            $status === 429 => BunceRateLimitException::class,
            $status >= 500 && $status <= 599 => BunceServerException::class,
            default => BunceApiException::class,
        };

        throw $class::fromResponse($response);
    }

    /**
     * Guzzle exceptions hold the request, and the request holds the X-Authorization header.
     * The previous exception only keeps the Guzzle class name and message, so dumping the chain never leaks the key.
     * The arguments are plain strings because a stack trace would otherwise carry the Guzzle exception itself.
     */
    private static function transportFailure(string $causeClass, string $causeMessage, int $causeCode): BunceTransportException
    {
        return new BunceTransportException(
            'The Bunce API request failed before a complete response was received.',
            0,
            new \RuntimeException($causeClass . ': ' . $causeMessage, $causeCode)
        );
    }

    /**
     * @return array<string, mixed>
     */
    private static function decode(ResponseInterface $response): array
    {
        $body = trim((string) $response->getBody());

        if ($body === '') {
            return [];
        }

        try {
            $decoded = json_decode($body, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            throw new BunceException('The Bunce API returned a response that is not valid JSON.', 0, $exception);
        }

        if ($body[0] !== '{' || ! is_array($decoded)) {
            throw new BunceException('The Bunce API returned a response that is not a JSON object.');
        }

        return $decoded;
    }

    /**
     * An empty payload must reach the API as `{}`, not as the empty list `[]`.
     *
     * @param array<string, mixed> $payload
     * @return array<string, mixed>|\stdClass
     */
    private static function jsonBody(array $payload): array|\stdClass
    {
        return $payload === [] ? new \stdClass() : $payload;
    }

    /**
     * @param array<mixed> $clientOptions
     * @return array<string, mixed>
     */
    private static function guzzleConfig(array $clientOptions): array
    {
        $config = [
            'http_errors' => false,
            'allow_redirects' => false,
            'timeout' => self::DEFAULT_TIMEOUT,
            'connect_timeout' => self::DEFAULT_CONNECT_TIMEOUT,
        ];

        if (isset($clientOptions['timeout'])) {
            $config['timeout'] = self::readTimeout($clientOptions['timeout'], 'timeout');
        }

        if (isset($clientOptions['connectTimeout'])) {
            $config['connect_timeout'] = self::readTimeout($clientOptions['connectTimeout'], 'connect timeout');
        }

        if (isset($clientOptions['handler'])) {
            $config['handler'] = $clientOptions['handler'];
        }

        return $config;
    }

    /**
     * @param array<mixed> $options
     * @return array<mixed>
     */
    private static function readClientOptions(array $options): array
    {
        $clientOptions = $options['clientOptions'] ?? [];

        return is_array($clientOptions) ? $clientOptions : [];
    }

    /**
     * @param array<mixed> $clientOptions
     */
    private static function readBaseUrl(array $clientOptions): string
    {
        $baseUrl = $clientOptions['baseUrl'] ?? self::DEFAULT_BASE_URL;

        if (! is_string($baseUrl)) {
            throw new BunceConfigurationException('The Bunce base URL must be a string.');
        }

        $baseUrl = rtrim($baseUrl, '/');

        self::assertSecureBaseUrl($baseUrl);

        return preg_match('#/v\d+$#', $baseUrl) === 1 ? $baseUrl : $baseUrl . '/v1';
    }

    private static function readTimeout(mixed $timeout, string $label): int|float
    {
        if ((! is_int($timeout) && ! is_float($timeout)) || ! ($timeout > 0)) {
            throw new BunceConfigurationException(sprintf('The Bunce %s must be a number greater than zero.', $label));
        }

        return $timeout;
    }

    private static function assertSecureBaseUrl(string $baseUrl): void
    {
        $parts = parse_url($baseUrl);

        if ($parts === false || ! isset($parts['scheme'], $parts['host'])) {
            throw new BunceConfigurationException('The Bunce base URL is not a valid URL.');
        }

        if (isset($parts['user']) || isset($parts['pass']) || isset($parts['query']) || isset($parts['fragment'])) {
            throw new BunceConfigurationException('The Bunce base URL must not contain user info, a query, or a fragment.');
        }

        $scheme = strtolower($parts['scheme']);
        $isLoopback = in_array(strtolower($parts['host']), ['localhost', '127.0.0.1', '[::1]'], true);

        if ($scheme !== 'https' && ! ($scheme === 'http' && $isLoopback)) {
            throw new BunceConfigurationException(
                'The Bunce base URL must use https (plain http is only allowed for localhost).'
            );
        }
    }

    /**
     * @param array<mixed> $options
     */
    private static function readSecretKey(#[\SensitiveParameter] array $options): string
    {
        $authentication = $options['authentication'] ?? null;
        $secretKey = is_array($authentication) ? ($authentication['secretKey'] ?? null) : null;

        if (! is_string($secretKey) || trim($secretKey) === '') {
            throw new BunceConfigurationException('The Bunce client was created without a secret key.');
        }

        // Guzzle rejects a header value with CR, LF or other control characters and its exception trace holds the key.
        if (preg_match('/[\x00-\x1F\x7F]/', $secretKey) === 1) {
            throw new BunceConfigurationException('The Bunce secret key must not contain control characters.');
        }

        return $secretKey;
    }
}
