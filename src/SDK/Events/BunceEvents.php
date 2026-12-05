<?php

declare(strict_types=1);

namespace trybunce\Bunce\SDK\Events;

use trybunce\Bunce\SDK\BunceClient;
use trybunce\Bunce\SDK\BuncePaginatedResult;

/**
 * Access the Bunce events API.
 */
class BunceEvents
{
    public function __construct(protected readonly BunceClient $client)
    {
    }

    /**
     * @param  array{name: string, description: string, parameters: list<array{name: string, type: string, required: bool, ...}>, ...}  $event
     * @return array{id: string, name: string, description: string, parameters: list<array{name: string, type: string, required: bool, ...}>, company_id?: string, created_at?: ?string, updated_at?: ?string, ...}
     */
    public function create(array $event): array
    {
        /** @var array{id: string, name: string, description: string, parameters: list<array{name: string, type: string, required: bool, ...}>, company_id?: string, created_at?: ?string, updated_at?: ?string, ...} $data */
        $data = BunceClient::data($this->client->post('/events', $event));

        return $data;
    }

    /**
     * @param  array{per_page?: int, cursor?: string}  $query
     *
     * Each page item is an event with id, name, description, and parameters.
     */
    public function list(array $query = []): BuncePaginatedResult
    {
        return BuncePaginatedResult::fromResponse($this->client->get('/events', $query));
    }

    /** @return array{id: string, name: string, description: string, parameters: list<array{name: string, type: string, required: bool, ...}>, company_id?: string, created_at?: ?string, updated_at?: ?string, ...} */
    public function get(string $eventId): array
    {
        $id = BunceClient::pathSegment($eventId, 'event ID');
        /** @var array{id: string, name: string, description: string, parameters: list<array{name: string, type: string, required: bool, ...}>, company_id?: string, created_at?: ?string, updated_at?: ?string, ...} $data */
        $data = BunceClient::data($this->client->get('/events/' . $id));

        return $data;
    }

    /** @param array<string, mixed> $payload */
    public function trigger(string $eventId, array $payload): bool
    {
        $response = $this->client->post('/events/trigger', ['event_id' => $eventId, 'payload' => $payload === [] ? new \stdClass() : $payload]);

        return ($response['success'] ?? false) === true;
    }

    public function delete(string $eventId): bool
    {
        $response = $this->client->delete('/events', ['event_id' => $eventId]);

        return ($response['success'] ?? false) === true;
    }
}
