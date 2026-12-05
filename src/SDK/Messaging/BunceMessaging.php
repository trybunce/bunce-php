<?php

declare(strict_types=1);

namespace trybunce\Bunce\SDK\Messaging;

use trybunce\Bunce\SDK\BunceClient;

/**
 * Access the Bunce messaging API.
 */
class BunceMessaging
{
    public function __construct(protected readonly BunceClient $client)
    {
    }
}
