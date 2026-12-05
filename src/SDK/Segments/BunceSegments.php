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
    /**
     * @param array{name: string, description?: ?string, add_all_customers?: ?bool} $segment
     * @return array<string, mixed>
     */
    public function create(array $segment): array
    {
        /** @var array<string, mixed> $data */
        $data = $this->client->post('/segments', $segment)['data'];
        return $data;
    }
}
