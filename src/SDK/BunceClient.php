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

        $this->baseUrl = self::DEFAULT_BASE_URL;
    }

    public function getBaseUrl(): string
    {
        return $this->baseUrl;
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
