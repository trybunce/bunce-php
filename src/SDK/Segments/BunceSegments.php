<?php

declare(strict_types=1);

namespace trybunce\Bunce\SDK\Segments;

use trybunce\Bunce\SDK\BunceClient;

/**
 * Access the Bunce segments API.
 *
 * @phpstan-type SegmentData array{id: string, name: string, description: ?string, conditions: mixed, type: string, all_customers: int|bool, customers_count?: int, created_at: ?string, updated_at?: ?string, ...}
 */
class BunceSegments
{
    public function __construct(protected readonly BunceClient $client)
    {
    }

    /**
     * @param array{name: string, description?: ?string, add_all_customers?: ?bool, ...} $segment
     * @return SegmentData
     */
    public function create(array $segment): array
    {
        /** @var SegmentData $data */
        $data = BunceClient::data($this->client->post('/segments', $segment));
        return $data;
    }

    /**
     * @param array{page?: int, per_page?: int} $query
     * @return list<SegmentData>
     */
    public function list(array $query = []): array
    {
        /** @var list<SegmentData> $data */
        $data = BunceClient::data($this->client->get('/segments', $query));
        return $data;
    }

    /** @return SegmentData */
    public function get(string $segmentId): array
    {
        $id = BunceClient::pathSegment($segmentId, 'segment ID');
        /** @var SegmentData $data */
        $data = BunceClient::data($this->client->get('/segments/' . $id));
        return $data;
    }

    /**
     * @param array{name?: ?string, description?: ?string, ...} $segment
     * @return SegmentData
     */
    public function update(string $segmentId, array $segment): array
    {
        $id = BunceClient::pathSegment($segmentId, 'segment ID');
        /** @var SegmentData $data */
        $data = BunceClient::data($this->client->patch('/segments/' . $id, $segment));
        return $data;
    }

    /** @param list<array{customer_id?: string, email?: string, first_name?: string, last_name?: string, phone_no?: string, devices?: list<array{device_type: string, device_token: string, ...}>, ...}> $customers */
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
