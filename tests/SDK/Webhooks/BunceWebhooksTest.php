<?php

declare(strict_types=1);

namespace trybunce\Bunce\Tests\SDK\Webhooks;

use PHPUnit\Framework\TestCase;
use trybunce\Bunce\SDK\Webhooks\BunceWebhookEvents;

final class BunceWebhooksTest extends TestCase
{
    public function testExposesEveryBroadcastEventName(): void
    {
        self::assertSame('broadcast.sent', BunceWebhookEvents::BROADCAST_SENT);
        self::assertSame('broadcast.delivered', BunceWebhookEvents::BROADCAST_DELIVERED);
        self::assertSame('broadcast.opened', BunceWebhookEvents::BROADCAST_OPENED);
        self::assertSame('broadcast.clicked', BunceWebhookEvents::BROADCAST_CLICKED);
        self::assertSame('broadcast.failed', BunceWebhookEvents::BROADCAST_FAILED);
        self::assertSame('broadcast.not_contacted', BunceWebhookEvents::BROADCAST_NOT_CONTACTED);
        self::assertSame('broadcast.complained', BunceWebhookEvents::BROADCAST_COMPLAINED);
        self::assertSame('broadcast.unsubscribed', BunceWebhookEvents::BROADCAST_UNSUBSCRIBED);
    }
}
