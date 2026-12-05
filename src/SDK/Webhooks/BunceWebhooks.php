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
     * Every event has `event` and `event_id`. A broadcast event adds the fields
     * below. Fields marked optional depend on the event and the channel:
     * `url` (clicked), `failure_reason` (failed), `not_contacted_reason`
     * (not_contacted) and `reason` (complained, unsubscribed).
     *
     * @return array{
     *     event: string,
     *     event_id: string,
     *     broadcast_id?: string,
     *     subject?: string,
     *     timestamp?: string,
     *     channel?: string,
     *     page_count?: int,
     *     sender?: array{name: string, email: string|null},
     *     recipient?: array{
     *         id: string,
     *         first_name: string,
     *         last_name: string,
     *         email: string|null,
     *         phone: string|null,
     *         company_customer_id: string
     *     },
     *     url?: string,
     *     failure_reason?: string|null,
     *     not_contacted_reason?: string|null,
     *     reason?: string|null,
     *     ...
     * }
     *
     * @throws BunceInvalidArgumentException
     */
    public static function parse(string $payload): array
    {
        try {
            $event = json_decode($payload, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            // The message must not include the payload: it can hold customer data.
            throw new BunceInvalidArgumentException('The webhook payload is not valid JSON.', 0, $exception);
        }

        // An empty JSON object and an empty JSON list both decode to [].
        if (! is_array($event) || ($event !== [] && array_is_list($event))) {
            throw new BunceInvalidArgumentException('The webhook payload is not a JSON object.');
        }

        if (! isset($event['event']) || ! is_string($event['event']) || $event['event'] === '') {
            throw new BunceInvalidArgumentException('The webhook payload has no event name.');
        }

        if (! isset($event['event_id']) || ! is_string($event['event_id']) || $event['event_id'] === '') {
            throw new BunceInvalidArgumentException('The webhook payload has no event id.');
        }

        /** @var array{event: string, event_id: string} $event */
        return $event;
    }
}
