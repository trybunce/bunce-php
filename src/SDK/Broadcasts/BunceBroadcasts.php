<?php

declare(strict_types=1);

namespace trybunce\Bunce\SDK\Broadcasts;

use trybunce\Bunce\SDK\BunceClient;
use trybunce\Bunce\SDK\BuncePaginatedResult;

/**
 * Access the Bunce broadcasts API.
 *
 * @phpstan-type BroadcastSummary array{id: string, channel: string, subject: string, title: string, message: string, message_type: string, created_at: string, total_sent: int, total_delivered: int, total_failed: int, total_complained: int|null, total_bounced: int, ...}
 * @phpstan-type BroadcastDetail array{id: string, channel: string, subject: string, title: string, message: string, message_type: string, created_at: string, total_sent: int, total_delivered: int, total_failed: int, total_complained: int|null, total_bounced: int, links: list<array{url: string, clicks: int, ...}>, meta: array{track_links?: bool, include_unsubscribe_link?: bool, ...}, ...}
 * @phpstan-type BroadcastLog array{id: string, status: string, action_at: string, response: string|null, broadcast: array{id: string, channel: string, subject: string|null, message_type: string, created_at: string, ...}|null, customer: array{customer_id: string, email: string|null, phone_no: string|null, first_name: string|null, last_name: string|null, ...}|null, ...}
 */
class BunceBroadcasts
{
    public function __construct(protected readonly BunceClient $client)
    {
    }

    /** @param array{subject: string, message: string, schedule_type: string, all_customers?: bool, recipients?: array{type: string, customers?: list<array<string, mixed>>, segments?: list<string>, ...}, schedule_date?: array{schedule_date: string, timezone: string, ...}, ...} $broadcast */
    public function sendEmail(array $broadcast): bool
    {
        $response = $this->client->post('/broadcast/send/email', self::withObjectVariables($broadcast));
        return ($response['success'] ?? false) === true;
    }

    /** @param array{subject: string, message: string, schedule_type: string, all_customers?: bool, recipients?: array{type: string, customers?: list<array<string, mixed>>, segments?: list<string>, ...}, schedule_date?: array{schedule_date: string, timezone: string, ...}, track_links: bool, include_unsubscribe_link: bool, ...} $broadcast */
    public function sendSms(array $broadcast): bool
    {
        $response = $this->client->post('/broadcast/send/sms', self::withObjectVariables($broadcast));
        return ($response['success'] ?? false) === true;
    }

    /** @param array{subject: string, message: string, schedule_type: string, all_customers?: bool, recipients?: array{type: string, customers?: list<array<string, mixed>>, segments?: list<string>, ...}, schedule_date?: array{schedule_date: string, timezone: string, ...}, ...} $broadcast */
    public function sendPushNotification(array $broadcast): bool
    {
        $response = $this->client->post('/broadcast/send/push-notification', self::withObjectVariables($broadcast));
        return ($response['success'] ?? false) === true;
    }

    /** @param array{subject: string, message: string, schedule_type: string, all_customers?: bool, recipients?: array{type: string, customers?: list<array<string, mixed>>, segments?: list<string>, ...}, schedule_date?: array{schedule_date: string, timezone: string, ...}, whatsapp_template_id: string, ...} $broadcast */
    public function sendWhatsapp(array $broadcast): bool
    {
        $response = $this->client->post('/broadcast/send/whatsapp', self::withObjectVariables($broadcast));
        return ($response['success'] ?? false) === true;
    }

    /**
     * Fetches one page of broadcasts. Each item in the result's data is a BroadcastSummary.
     *
     * @param array{per_page?: int, cursor?: string} $query
     */
    public function list(array $query = []): BuncePaginatedResult
    {
        return BuncePaginatedResult::fromResponse($this->client->get('/broadcast', $query));
    }

    /** @return BroadcastDetail */
    public function get(string $broadcastId): array
    {
        $id = BunceClient::pathSegment($broadcastId, 'broadcast ID');
        /** @var BroadcastDetail $data */
        $data = BunceClient::data($this->client->get('/broadcast/' . $id));
        return $data;
    }

    /**
     * Fetches one page of delivery and engagement logs, newest first. Each item in the result's data is a BroadcastLog.
     * The broadcast and customer keys are null when the record can no longer be resolved.
     *
     * @param array{statuses?: list<string>, channel?: string, broadcast_id?: string, customer_ids?: list<string>, from?: string, to?: string, per_page?: int, cursor?: string} $query
     */
    public function listLogs(array $query = []): BuncePaginatedResult
    {
        return BuncePaginatedResult::fromResponse($this->client->get('/broadcast/logs', $query));
    }

    /**
     * Empty `variables` must reach the API as `{}`, not as the empty list `[]`.
     *
     * @param array<string, mixed> $broadcast
     * @return array<string, mixed>
     */
    private static function withObjectVariables(array $broadcast): array
    {
        if (($broadcast['variables'] ?? null) === []) {
            $broadcast['variables'] = new \stdClass();
        }

        return $broadcast;
    }
}
