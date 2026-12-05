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
    /**
     * @param array{name: string, data_type: string, ...} $attribute
     * @return array{id?: string, name?: string, data_type?: string, ...}
     */
    public function create(array $attribute): array
    {
        /** @var array{id?: string, name?: string, data_type?: string, ...} $data */
        $data = $this->client->post('/attributes', $attribute)['data'];
        return $data;
    }

}
