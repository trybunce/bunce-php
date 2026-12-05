<?php

declare(strict_types=1);

namespace trybunce\Bunce\SDK\Segments;

use trybunce\Bunce\SDK\BunceClient;

/**
 * Access the Bunce segments API.
 */
class BunceSegments
{
    public function __construct(protected readonly BunceClient $client)
    {
    }
}
