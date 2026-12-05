<?php

declare(strict_types=1);

namespace trybunce\Bunce\SDK\Messaging;

use trybunce\Bunce\SDK\BunceClient;

/**
 * Access the Bunce messaging API.
 */
class BunceMessaging
{
    public function __construct(protected readonly BunceClient $client)
    {
    }
    /**
     * @param array{subject: string, message: string, channel: string} $template
     * @return array<string, mixed>
     */
    public function createTemplate(array $template): array
    {
        /** @var array<string, mixed> $data */
        $data = $this->client->post('/messaging/transactional/templates', $template)['data'];
        return $data;
    }

}
