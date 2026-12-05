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
     * @param  array{name: string, description: string, parameters: list<array{name: string, type: string, required: bool}>}  $event
     * @return array<string, mixed>
     */
    public function create(array $event): array
    {
        /** @var array<string, mixed> $data */
        $data = $this->client->post('/events', $event)['data'];

        return $data;
    }
    /**
     * @param  array{per_page?: int, cursor?: string}  $query
     */
    public function list(array $query = []): BuncePaginatedResult
    {
        return BuncePaginatedResult::fromResponse($this->client->get('/events', $query));
    }
    /** @return array<string, mixed> */
    public function get(string $eventId): array
    {
        $id = BunceClient::pathSegment($eventId, 'event ID');
        /** @var array<string, mixed> $data */
        $data = $this->client->get('/events/' . $id)['data'];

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
