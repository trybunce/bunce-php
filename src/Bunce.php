<?php

declare(strict_types=1);

namespace trybunce\Bunce;

use trybunce\Bunce\Versions\BunceAPIV1;

/**
 * Entry point of the Bunce SDK.
 *
 * @property-read BunceAPIV1 $V1
 */
class Bunce
{
    public const VERSION = '0.1.0';

    private readonly BunceAPIV1 $v1;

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
        $this->v1 = new BunceAPIV1($options);
    }

    public function __get(string $name): ?BunceAPIV1
    {
        if ($name === 'V1') {
            return $this->v1;
        }

        return null;
    }
}
