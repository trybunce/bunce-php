<?php

declare(strict_types=1);

namespace trybunce\Bunce\Versions;

use trybunce\Bunce\SDK\BunceClient;

/**
 * The v1 API: one shared client and the resources that use it.
 */
class BunceAPIV1
{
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
        $client = new BunceClient($options);
    }

    public function __get(string $name): ?object
    {
        return null;
    }
}
