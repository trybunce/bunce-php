<?php

declare(strict_types=1);

namespace trybunce\Bunce\SDK\Webhooks;

/**
 * Event names Bunce sends in the `event` field of an outgoing webhook.
 */
abstract class BunceWebhookEvents
{
    public const BROADCAST_SENT = 'broadcast.sent';

    public const BROADCAST_DELIVERED = 'broadcast.delivered';

    public const BROADCAST_OPENED = 'broadcast.opened';

    public const BROADCAST_CLICKED = 'broadcast.clicked';

    public const BROADCAST_FAILED = 'broadcast.failed';

    public const BROADCAST_NOT_CONTACTED = 'broadcast.not_contacted';

    public const BROADCAST_COMPLAINED = 'broadcast.complained';

    public const BROADCAST_UNSUBSCRIBED = 'broadcast.unsubscribed';
}
