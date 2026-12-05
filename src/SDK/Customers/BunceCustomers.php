<?php

declare(strict_types=1);

namespace trybunce\Bunce\SDK\Customers;

use trybunce\Bunce\SDK\BunceClient;

/**
 * Access the Bunce customers API.
 */
class BunceCustomers
{
    public function __construct(protected readonly BunceClient $client)
    {
    }
}
