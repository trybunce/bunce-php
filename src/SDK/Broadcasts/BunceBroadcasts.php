<?php

declare(strict_types=1);

namespace trybunce\Bunce\SDK\Broadcasts;

use trybunce\Bunce\SDK\BunceClient;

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
}
