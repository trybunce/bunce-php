<?php

declare(strict_types=1);

namespace trybunce\Bunce\SDK\Attributes;

use trybunce\Bunce\SDK\BunceClient;

/**
 * Access the Bunce attributes API.
 */
class BunceAttributes
{
    public function __construct(protected readonly BunceClient $client)
    {
    }
}
