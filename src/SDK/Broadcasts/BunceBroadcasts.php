<?php

declare(strict_types=1);

namespace trybunce\Bunce\SDK\Broadcasts;

use trybunce\Bunce\SDK\BunceClient;

/**
 * Access the Bunce broadcasts API.
 */
class BunceBroadcasts
{
    public function __construct(protected readonly BunceClient $client)
    {
    }
}
