<?php

declare(strict_types=1);

namespace trybunce\Bunce\SDK\Events;

use trybunce\Bunce\SDK\BunceClient;

/**
 * Access the Bunce events API.
 */
class BunceEvents
{
    public function __construct(protected readonly BunceClient $client)
    {
    }
}
