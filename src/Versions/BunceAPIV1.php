<?php

declare(strict_types=1);

namespace trybunce\Bunce\Versions;

use trybunce\Bunce\SDK\Attributes\BunceAttributes;
use trybunce\Bunce\SDK\Broadcasts\BunceBroadcasts;
use trybunce\Bunce\SDK\BunceClient;
use trybunce\Bunce\SDK\Customers\BunceCustomers;
use trybunce\Bunce\SDK\Events\BunceEvents;
use trybunce\Bunce\SDK\Messaging\BunceMessaging;
use trybunce\Bunce\SDK\Segments\BunceSegments;

/**
 * The v1 API: one shared client and the resources that use it.
 *
 * @property-read BunceBroadcasts $Broadcasts
 *
 * @property-read BunceAttributes $Attributes
 *
 * @property-read BunceSegments $Segments
 *
 * @property-read BunceMessaging $Messaging
 *
 * @property-read BunceEvents $Events
 *
 * @property-read BunceCustomers $Customers
 */
class BunceAPIV1
{
    private readonly BunceClient $client;

    /** @var array<string, object> */
    private array $resources = [];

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
        $this->client = new BunceClient($options);
    }

    public function __get(string $name): ?object
    {
        if ($name === 'Customers') {
            return $this->resources[$name] ??= new BunceCustomers($this->client);
        }

        if ($name === 'Events') {
            return $this->resources[$name] ??= new BunceEvents($this->client);
        }

        if ($name === 'Messaging') {
            return $this->resources[$name] ??= new BunceMessaging($this->client);
        }

        if ($name === 'Segments') {
            return $this->resources[$name] ??= new BunceSegments($this->client);
        }

        if ($name === 'Attributes') {
            return $this->resources[$name] ??= new BunceAttributes($this->client);
        }

        if ($name === 'Broadcasts') {
            return $this->resources[$name] ??= new BunceBroadcasts($this->client);
        }

        return null;
    }
}
