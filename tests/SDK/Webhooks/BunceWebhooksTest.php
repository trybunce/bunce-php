<?php

declare(strict_types=1);

namespace trybunce\Bunce\Tests\SDK\Webhooks;

use JsonException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use trybunce\Bunce\Exceptions\BunceInvalidArgumentException;
use trybunce\Bunce\SDK\Webhooks\BunceWebhookEvents;
use trybunce\Bunce\SDK\Webhooks\BunceWebhooks;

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

    public function testParsesAWebhookPayloadIntoAnArray(): void
    {
        $payload = json_encode([
            'event' => 'broadcast.clicked',
            'event_id' => '01j8z6f3q2m9r7t1v4x5y6z7d1',
            'broadcast_id' => '01j8y9k2m3n4p5q6r7s8t9u0v1',
            'recipient' => ['id' => '01j8x1y2z3a4b5c6d7e8f9g0h1', 'email' => null],
            'url' => 'https://acme.test/offer',
        ], JSON_THROW_ON_ERROR);

        $event = BunceWebhooks::parse($payload);

        self::assertSame(BunceWebhookEvents::BROADCAST_CLICKED, $event['event']);
        self::assertSame('01j8z6f3q2m9r7t1v4x5y6z7d1', $event['event_id']);
        self::assertSame(['id' => '01j8x1y2z3a4b5c6d7e8f9g0h1', 'email' => null], $event['recipient'] ?? null);
        self::assertSame('https://acme.test/offer', $event['url'] ?? null);
    }

    public function testRejectsAPayloadThatIsNotValidJson(): void
    {
        $payload = '{"event": "broadcast.sent", "recipient": {"email": "ada@example.test"';

        try {
            BunceWebhooks::parse($payload);
            self::fail('Expected a BunceInvalidArgumentException.');
        } catch (BunceInvalidArgumentException $exception) {
            self::assertInstanceOf(JsonException::class, $exception->getPrevious());
            self::assertStringNotContainsString('ada@example.test', $exception->getMessage());
            self::assertStringNotContainsString('broadcast.sent', $exception->getMessage());
        }
    }

    public function testRejectsAnEmptyPayload(): void
    {
        $this->expectException(BunceInvalidArgumentException::class);

        BunceWebhooks::parse('');
    }

    #[DataProvider('payloadsThatAreNotJsonObjects')]
    public function testRejectsAPayloadThatIsNotAJsonObject(string $payload): void
    {
        $this->expectException(BunceInvalidArgumentException::class);

        BunceWebhooks::parse($payload);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function payloadsThatAreNotJsonObjects(): array
    {
        return [
            'null' => ['null'],
            'true' => ['true'],
            'number' => ['42'],
            'string' => ['"broadcast.sent"'],
            'list of events' => ['[{"event": "broadcast.sent", "event_id": "evt_1"}]'],
            'list of strings' => ['["broadcast.sent"]'],
        ];
    }

    #[DataProvider('payloadsWithoutAnEventName')]
    public function testRejectsAPayloadWithoutAnEventName(string $payload): void
    {
        $this->expectException(BunceInvalidArgumentException::class);
        $this->expectExceptionMessage('event name');

        BunceWebhooks::parse($payload);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function payloadsWithoutAnEventName(): array
    {
        return [
            'empty object' => ['{}'],
            'missing' => ['{"event_id": "evt_1"}'],
            'null' => ['{"event": null, "event_id": "evt_1"}'],
            'empty' => ['{"event": "", "event_id": "evt_1"}'],
            'not a string' => ['{"event": 7, "event_id": "evt_1"}'],
            'list' => ['{"event": ["broadcast.sent"], "event_id": "evt_1"}'],
        ];
    }

    #[DataProvider('payloadsWithoutAnEventId')]
    public function testRejectsAPayloadWithoutAnEventId(string $payload): void
    {
        $this->expectException(BunceInvalidArgumentException::class);
        $this->expectExceptionMessage('event id');

        BunceWebhooks::parse($payload);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function payloadsWithoutAnEventId(): array
    {
        return [
            'missing' => ['{"event": "broadcast.sent"}'],
            'null' => ['{"event": "broadcast.sent", "event_id": null}'],
            'empty' => ['{"event": "broadcast.sent", "event_id": ""}'],
            'not a string' => ['{"event": "broadcast.sent", "event_id": 12}'],
            'object' => ['{"event": "broadcast.sent", "event_id": {"id": "evt_1"}}'],
        ];
    }
}
