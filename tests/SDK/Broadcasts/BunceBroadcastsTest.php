<?php

declare(strict_types=1);

namespace trybunce\Bunce\Tests\SDK\Broadcasts;

use trybunce\Bunce\Bunce;
use trybunce\Bunce\Exceptions\BunceException;
use trybunce\Bunce\Exceptions\BunceInvalidArgumentException;
use trybunce\Bunce\Tests\TestCase;

final class BunceBroadcastsTest extends TestCase
{
    public function testSendEmailPostsPayloadAndReturnsSuccess(): void
    {
        $payload = ['subject' => 'News', 'message' => 'Hello', 'schedule_type' => 'send-now', 'sender_email' => 'sender@example.com', 'sender_name' => 'Sender', 'email' => 'a@example.com', 'message_type' => 'otp'];
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => null])]);
        self::assertTrue($bunce->V1->Broadcasts->sendEmail($payload));
        self::assertSame('POST', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/broadcast/send/email', (string) $this->lastRequest()->getUri());
        self::assertSame(json_encode($payload, JSON_THROW_ON_ERROR), (string) $this->lastRequest()->getBody());
    }

    public function testSendSmsPostsPayloadAndReturnsSuccess(): void
    {
        $payload = ['subject' => 'News', 'message' => 'Hello', 'schedule_type' => 'send-now', 'track_links' => true, 'include_unsubscribe_link' => true];
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => null])]);
        self::assertTrue($bunce->V1->Broadcasts->sendSms($payload));
        self::assertSame('POST', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/broadcast/send/sms', (string) $this->lastRequest()->getUri());
        self::assertSame(json_encode($payload, JSON_THROW_ON_ERROR), (string) $this->lastRequest()->getBody());
    }

    public function testSendPushNotificationPostsPayloadAndReturnsSuccess(): void
    {
        $payload = ['subject' => 'News', 'message' => 'Hello', 'schedule_type' => 'send-now', 'all_customers' => true];
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => null])]);
        self::assertTrue($bunce->V1->Broadcasts->sendPushNotification($payload));
        self::assertSame('POST', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/broadcast/send/push-notification', (string) $this->lastRequest()->getUri());
        self::assertSame(json_encode($payload, JSON_THROW_ON_ERROR), (string) $this->lastRequest()->getBody());
    }

    public function testSendWhatsappPostsPayloadAndReturnsSuccess(): void
    {
        $payload = ['subject' => 'News', 'message' => 'Hello', 'schedule_type' => 'send-now', 'whatsapp_template_id' => 'template-1'];
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => null])]);
        self::assertTrue($bunce->V1->Broadcasts->sendWhatsapp($payload));
        self::assertSame('POST', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/broadcast/send/whatsapp', (string) $this->lastRequest()->getUri());
        self::assertSame(json_encode($payload, JSON_THROW_ON_ERROR), (string) $this->lastRequest()->getBody());
    }

    public function testListSendsQueryAndReturnsPage(): void
    {
        $data = [['id' => 'broadcast-1', 'subject' => 'News']];
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => $data, 'meta' => ['has_next_page' => true, 'next_page_cursor' => 'next']])]);
        $result = $bunce->V1->Broadcasts->list(['per_page' => 10, 'cursor' => 'abc']);
        self::assertSame('GET', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/broadcast?per_page=10&cursor=abc', (string) $this->lastRequest()->getUri());
        self::assertSame($data, $result->data);
        self::assertSame('next', $result->nextCursor());
    }

    public function testGetEncodesIdAndReturnsData(): void
    {
        $data = ['id' => 'a b@c', 'subject' => 'News'];
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => $data])]);
        self::assertSame($data, $bunce->V1->Broadcasts->get('a b@c'));
        self::assertSame('GET', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/broadcast/a%20b%40c', (string) $this->lastRequest()->getUri());
    }

    public function testListLogsSendsFiltersAndReturnsPage(): void
    {
        $data = [['id' => 'log-1', 'status' => 'sent']];
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => $data, 'meta' => ['has_next_page' => true, 'next_page_cursor' => 'next']])]);
        $result = $bunce->V1->Broadcasts->listLogs(['statuses' => ['sent', 'opened'], 'customer_ids' => ['c-1', 'c-2'], 'from' => '2026-11-01', 'to' => '2026-11-30']);
        self::assertSame('GET', $this->lastRequest()->getMethod());
        self::assertSame('/v1/broadcast/logs', $this->lastRequest()->getUri()->getPath());
        parse_str($this->lastRequest()->getUri()->getQuery(), $query);
        self::assertSame(['sent', 'opened'], $query['statuses']);
        self::assertSame(['c-1', 'c-2'], $query['customer_ids']);
        self::assertSame('2026-11-01', $query['from']);
        self::assertSame('2026-11-30', $query['to']);
        self::assertSame($data, $result->data);
        self::assertSame('next', $result->nextCursor());
    }

    public function testSendSchedulesSegmentRecipientsForLater(): void
    {
        $broadcast = [
            'subject' => 'News',
            'message' => 'Hello',
            'schedule_type' => 'send-later',
            'schedule_date' => ['schedule_date' => '2026-12-12T09:00:00Z', 'timezone' => 'UTC'],
            'recipients' => ['type' => 'segment', 'segments' => ['seg-1']],
        ];
        $bunce = $this->bunce([$this->jsonResponse(['success' => true])]);
        self::assertTrue($bunce->V1->Broadcasts->sendPushNotification($broadcast));
        self::assertSame('{"subject":"News","message":"Hello","schedule_type":"send-later","schedule_date":{"schedule_date":"2026-12-12T09:00:00Z","timezone":"UTC"},"recipients":{"type":"segment","segments":["seg-1"]}}', (string) $this->lastRequest()->getBody());
    }

    public function testSendToAllCustomersDoesNotAddRecipients(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true])]);
        self::assertTrue($bunce->V1->Broadcasts->sendPushNotification(['subject' => 'News', 'message' => 'Hello', 'schedule_type' => 'send-now', 'all_customers' => true]));
        self::assertSame('{"subject":"News","message":"Hello","schedule_type":"send-now","all_customers":true}', (string) $this->lastRequest()->getBody());
    }

    public function testGetRejectsUnsafeIdsBeforeSending(): void
    {
        foreach (['', ' ', '.', '..', 'a/b'] as $id) {
            $bunce = $this->bunce([]);
            try {
                $bunce->V1->Broadcasts->get($id);
                self::fail('Expected an invalid broadcast ID to be rejected.');
            } catch (BunceInvalidArgumentException) {
                self::assertSame([], $this->requests());
            }
        }
    }

    public function testListsOmitQueryByDefault(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => []]), $this->jsonResponse(['success' => true, 'data' => []])]);
        $bunce->V1->Broadcasts->list();
        self::assertSame('https://api.bunce.so/v1/broadcast', (string) $this->lastRequest()->getUri());
        $bunce->V1->Broadcasts->listLogs();
        self::assertSame('https://api.bunce.so/v1/broadcast/logs', (string) $this->lastRequest()->getUri());
    }

    public function testSendReturnsFalseWhenSuccessIsAbsent(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['message' => 'not successful'])]);
        self::assertFalse($bunce->V1->Broadcasts->sendEmail(['subject' => 'News', 'message' => 'Hello', 'schedule_type' => 'send-now']));
    }

    public function testSendEmailReturnsTrueOnlyWhenSuccessIsTrue(): void
    {
        $broadcast = ['subject' => 'News', 'message' => 'Hello', 'schedule_type' => 'send-now'];
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'message' => 'Broadcast queued', 'data' => null]), $this->jsonResponse(['success' => false, 'message' => 'Broadcast rejected'])]);
        self::assertTrue($bunce->V1->Broadcasts->sendEmail($broadcast));
        self::assertFalse($bunce->V1->Broadcasts->sendEmail($broadcast));
    }

    public function testSendSmsReturnsTrueOnlyWhenSuccessIsTrue(): void
    {
        $broadcast = ['subject' => 'News', 'message' => 'Hello', 'schedule_type' => 'send-now', 'track_links' => true, 'include_unsubscribe_link' => true];
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'message' => 'Broadcast queued', 'data' => null]), $this->jsonResponse(['success' => false, 'message' => 'Broadcast rejected'])]);
        self::assertTrue($bunce->V1->Broadcasts->sendSms($broadcast));
        self::assertFalse($bunce->V1->Broadcasts->sendSms($broadcast));
    }

    public function testSendPushNotificationReturnsTrueOnlyWhenSuccessIsTrue(): void
    {
        $broadcast = ['subject' => 'News', 'message' => 'Hello', 'schedule_type' => 'send-now'];
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'message' => 'Broadcast queued', 'data' => null]), $this->jsonResponse(['success' => false, 'message' => 'Broadcast rejected'])]);
        self::assertTrue($bunce->V1->Broadcasts->sendPushNotification($broadcast));
        self::assertFalse($bunce->V1->Broadcasts->sendPushNotification($broadcast));
    }

    public function testSendWhatsappReturnsTrueOnlyWhenSuccessIsTrue(): void
    {
        $broadcast = ['subject' => 'News', 'message' => 'Hello', 'schedule_type' => 'send-now', 'whatsapp_template_id' => 'template-1'];
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'message' => 'Broadcast queued', 'data' => null]), $this->jsonResponse(['success' => false, 'message' => 'Broadcast rejected'])]);
        self::assertTrue($bunce->V1->Broadcasts->sendWhatsapp($broadcast));
        self::assertFalse($bunce->V1->Broadcasts->sendWhatsapp($broadcast));
    }

    public function testGetRejectsAResponseWithoutData(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true])]);

        $this->expectException(BunceException::class);
        $this->expectExceptionMessage('The Bunce API response has no data.');

        $bunce->V1->Broadcasts->get('broadcast-1');
    }

    public function testSendMethodsSendEmptyVariablesAsAJsonObject(): void
    {
        $payload = ['subject' => 'News', 'message' => 'Hello', 'schedule_type' => 'send-now', 'variables' => []];
        $calls = [
            'sendEmail' => static fn (Bunce $bunce): bool => $bunce->V1->Broadcasts->sendEmail($payload),
            'sendSms' => static fn (Bunce $bunce): bool => $bunce->V1->Broadcasts->sendSms([...$payload, 'track_links' => true, 'include_unsubscribe_link' => true]),
            'sendPushNotification' => static fn (Bunce $bunce): bool => $bunce->V1->Broadcasts->sendPushNotification($payload),
            'sendWhatsapp' => static fn (Bunce $bunce): bool => $bunce->V1->Broadcasts->sendWhatsapp([...$payload, 'whatsapp_template_id' => 'wa-1']),
        ];

        foreach ($calls as $method => $call) {
            self::assertTrue($call($this->bunce([$this->jsonResponse(['success' => true, 'data' => null])])), $method);
            self::assertStringContainsString('"variables":{}', (string) $this->lastRequest()->getBody(), $method);
        }
    }
}
