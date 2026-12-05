<?php

declare(strict_types=1);

namespace trybunce\Bunce\SDK\Broadcasts;

use trybunce\Bunce\SDK\BunceClient;
use trybunce\Bunce\SDK\BuncePaginatedResult;

/**
 * Access the Bunce broadcasts API.
 */
class BunceBroadcasts
{
    public function __construct(protected readonly BunceClient $client)
    {
    }
    /** @param array<string, mixed> $broadcast */
    public function sendEmail(array $broadcast): bool
    {
        $response = $this->client->post('/broadcast/send/email', $broadcast);
        return ($response['success'] ?? false) === true;
    }
    /** @param array<string, mixed> $broadcast */
    public function sendSms(array $broadcast): bool
    {
        $response = $this->client->post('/broadcast/send/sms', $broadcast);
        return ($response['success'] ?? false) === true;
    }
    /** @param array<string, mixed> $broadcast */
    public function sendPushNotification(array $broadcast): bool
    {
        $response = $this->client->post('/broadcast/send/push-notification', $broadcast);
        return ($response['success'] ?? false) === true;
    }
    /** @param array<string, mixed> $broadcast */
    public function sendWhatsapp(array $broadcast): bool
    {
        $response = $this->client->post('/broadcast/send/whatsapp', $broadcast);
        return ($response['success'] ?? false) === true;
    }
    /** @param array{per_page?: int, cursor?: string} $query */
    public function list(array $query = []): BuncePaginatedResult
    {
        return BuncePaginatedResult::fromResponse($this->client->get('/broadcast', $query));
    }
    /** @return array<string, mixed> */
    public function get(string $broadcastId): array
    {
        $id = BunceClient::pathSegment($broadcastId, 'broadcast ID');
        /** @var array<string, mixed> $data */
        $data = $this->client->get('/broadcast/' . $id)['data'];
        return $data;
    }
    /** @param array{statuses?: list<string>, channel?: string, broadcast_id?: string, customer_ids?: list<string>, from?: string, to?: string, per_page?: int, cursor?: string} $query */
    public function listLogs(array $query = []): BuncePaginatedResult
    {
        return BuncePaginatedResult::fromResponse($this->client->get('/broadcast/logs', $query));
    }
}
