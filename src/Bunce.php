<?php

declare(strict_types=1);

namespace Bunce;

use Bunce\SDK\Attributes\BunceAttributes;
use Bunce\SDK\Broadcasts\BunceBroadcasts;
use Bunce\SDK\Customers\BunceCustomers;
use Bunce\SDK\Events\BunceEvents;
use Bunce\SDK\Messaging\BunceMessaging;
use Bunce\SDK\Segments\BunceSegments;
use Bunce\Versions\BunceAPIV1;

/**
 * Entry point of the Bunce SDK. The resources of the v1 API are properties of this class.
 *
 * @property-read BunceCustomers $Customers
 * @property-read BunceEvents $Events
 * @property-read BunceMessaging $Messaging
 * @property-read BunceSegments $Segments
 * @property-read BunceAttributes $Attributes
 * @property-read BunceBroadcasts $Broadcasts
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

    /**
     * Returns the resource with this name, or null for an unknown name.
     */
    public function __get(string $name): ?object
    {
        return $this->v1->__get($name);
    }
}
