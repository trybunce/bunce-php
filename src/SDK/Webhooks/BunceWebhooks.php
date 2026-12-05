<?php

declare(strict_types=1);

namespace trybunce\Bunce\SDK\Webhooks;

use JsonException;
use trybunce\Bunce\Exceptions\BunceInvalidArgumentException;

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
     *
     * @throws BunceInvalidArgumentException
     */
    public static function parse(string $payload): array
    {
        try {
            /** @var array<string, mixed> */
            return json_decode($payload, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            // The message must not include the payload: it can hold customer data.
            throw new BunceInvalidArgumentException('The webhook payload is not valid JSON.', 0, $exception);
        }
    }
}
