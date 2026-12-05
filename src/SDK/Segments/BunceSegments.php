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
    /**
     * @param array{page?: int, per_page?: int} $query
     * @return list<array<string, mixed>>
     */
    public function list(array $query = []): array
    {
        /** @var list<array<string, mixed>> $data */
        $data = $this->client->get('/segments', $query)['data'];
        return $data;
    }
    /** @return array<string, mixed> */
    public function get(string $segmentId): array
    {
        $id = BunceClient::pathSegment($segmentId, 'segment ID');
        /** @var array<string, mixed> $data */
        $data = $this->client->get('/segments/' . $id)['data'];
        return $data;
    }
    /**
     * @param array{name?: ?string, description?: ?string} $segment
     * @return array<string, mixed>
     */
    public function update(string $segmentId, array $segment): array
    {
        $id = BunceClient::pathSegment($segmentId, 'segment ID');
        /** @var array<string, mixed> $data */
        $data = $this->client->patch('/segments/' . $id, $segment)['data'];
        return $data;
    }
    /** @param list<array{customer_id?: string, email?: string, first_name?: string, last_name?: string, phone_no?: string, devices?: list<array{device_type: string, device_token: string}>}> $customers */
    public function addCustomers(string $segmentId, array $customers): bool
    {
        $id = BunceClient::pathSegment($segmentId, 'segment ID');
        $response = $this->client->post('/segments/' . $id . '/customers', ['customers' => $customers]);
        return ($response['success'] ?? false) === true;
    }
    public function addAllCustomers(string $segmentId): bool
    {
        $id = BunceClient::pathSegment($segmentId, 'segment ID');
        $response = $this->client->post('/segments/' . $id . '/all-customers');
        return ($response['success'] ?? false) === true;
    }
    /** @param list<string> $customers */
    public function removeCustomers(string $segmentId, array $customers): bool
    {
        $id = BunceClient::pathSegment($segmentId, 'segment ID');
        $response = $this->client->delete('/segments/' . $id . '/customers', ['customers' => $customers]);
        return ($response['success'] ?? false) === true;
    }
}
