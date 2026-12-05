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
        $data = BunceClient::data($this->client->post('/attributes', $attribute));
        return $data;
    }

    /**
     * Each page item has shape array{id?: string, name?: string, data_type?: string, ...}.
     *
     * @param array{per_page?: int, cursor?: string} $query
     */
    public function list(array $query = []): \trybunce\Bunce\SDK\BuncePaginatedResult
    {
        return \trybunce\Bunce\SDK\BuncePaginatedResult::fromResponse($this->client->get('/attributes', $query));
    }

    /**
     * @param array{name?: string|null, data_type?: string|null, ...} $attribute
     * @return array{id?: string, name?: string, data_type?: string, ...}
     */
    public function update(string $attributeId, array $attribute): array
    {
        /** @var array{id?: string, name?: string, data_type?: string, ...} $data */
        $data = BunceClient::data($this->client->patch('/attributes/' . BunceClient::pathSegment($attributeId, 'attribute ID'), $attribute));
        return $data;
    }

    public function delete(string $attributeId): bool
    {
        return ($this->client->delete('/attributes/' . BunceClient::pathSegment($attributeId, 'attribute ID'))['success'] ?? false) === true;
    }

    /**
     * Each row identifies the customer by customer_id, customer_email, or customer.
     *
     * @param list<array{id: string, value: string, customer_id?: string, customer_email?: string, customer?: array<string, mixed>, ...}> $values
     */
    public function setCustomerValues(array $values): \trybunce\Bunce\SDK\BunceBulkResult
    {
        return \trybunce\Bunce\SDK\BunceBulkResult::fromResponse($this->client->post('/attributes/customers', ['attributes' => $values]));
    }

}
