<?php

declare(strict_types=1);

namespace trybunce\Bunce\SDK;

use trybunce\Bunce\Exceptions\BunceConfigurationException;

class BunceClient
{
    public const DEFAULT_BASE_URL = 'https://api.bunce.so/v1';

    private readonly string $baseUrl;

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
    public function __construct(array $options)
    {
        self::readSecretKey($options);

        $this->baseUrl = self::readBaseUrl(self::readClientOptions($options));
    }

    public function getBaseUrl(): string
    {
        return $this->baseUrl;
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

        return preg_match('#/v\d+$#', $baseUrl) === 1 ? $baseUrl : $baseUrl . '/v1';
    }

    /**
     * @param array<mixed> $options
     */
    private static function readSecretKey(array $options): string
    {
        $authentication = $options['authentication'] ?? null;
        $secretKey = is_array($authentication) ? ($authentication['secretKey'] ?? null) : null;

        if (! is_string($secretKey) || trim($secretKey) === '') {
            throw new BunceConfigurationException('The Bunce client was created without a secret key.');
        }

        return $secretKey;
    }
}
