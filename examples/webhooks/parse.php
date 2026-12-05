<?php

declare(strict_types=1);

use trybunce\Bunce\Exceptions\BunceInvalidArgumentException;
use trybunce\Bunce\SDK\Webhooks\BunceWebhookEvents;
use trybunce\Bunce\SDK\Webhooks\BunceWebhooks;

// Parsing a webhook needs no secret key, so this file skips examples/bootstrap.php.
require __DIR__ . '/../../vendor/autoload.php';

try {
    $event = BunceWebhooks::parse((string) file_get_contents('php://input'));
} catch (BunceInvalidArgumentException) {
    // Not a Bunce webhook payload. Do not echo the body back.
    http_response_code(400);

    return;
}

// Bunce retries failed deliveries, so skip an event_id you have already handled.
// Store the event or queue it here, then do the slow work after you reply.
if ($event['event'] === BunceWebhookEvents::BROADCAST_FAILED) {
    error_log(sprintf('Broadcast delivery failed (event %s).', $event['event_id']));
}

// Reply 2xx quickly so Bunce does not retry.
http_response_code(200);
