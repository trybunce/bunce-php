<?php

declare(strict_types=1);

namespace trybunce\Bunce\SDK\Webhooks;

/**
 * Parses outgoing Bunce webhook payloads.
 *
 * This class is not a V1 resource. It needs no secret key and sends no request.
 */
class BunceWebhooks
{
    /**
     * Decode the raw body of an incoming webhook request.
     *
     * @return array<string, mixed>
     */
    public static function parse(string $payload): array
    {
        /** @var array<string, mixed> */
        return json_decode($payload, true, 512, JSON_THROW_ON_ERROR);
    }
}
