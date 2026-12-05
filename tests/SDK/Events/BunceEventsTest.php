<?php

declare(strict_types=1);

namespace trybunce\Bunce\Tests\SDK\Events;

use trybunce\Bunce\Bunce;
use trybunce\Bunce\Exceptions\BunceException;
use trybunce\Bunce\Exceptions\BunceInvalidArgumentException;
use trybunce\Bunce\Tests\TestCase;

final class BunceEventsTest extends TestCase
{
    public function testCreateSendsEventAndReturnsData(): void
    {
        $event = ['name' => 'Purchase', 'description' => 'A purchase', 'parameters' => [['name' => 'amount', 'type' => 'numeric', 'required' => true]]];
        $data = ['id' => 'event-1'] + $event;
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => $data], 201)]);

        self::assertSame($data, $bunce->V1->Events->create($event));
        self::assertSame('POST', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/events', (string) $this->lastRequest()->getUri());
        self::assertSame('{"name":"Purchase","description":"A purchase","parameters":[{"name":"amount","type":"numeric","required":true}]}', (string) $this->lastRequest()->getBody());
    }

    public function testListSendsQueryAndReturnsPage(): void
    {
        $data = [['id' => 'event-1', 'name' => 'Purchase']];
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => $data, 'meta' => ['has_next_page' => true, 'next_page_cursor' => 'next']])]);

        $result = $bunce->V1->Events->list(['per_page' => 10, 'cursor' => 'abc']);
        self::assertSame('GET', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/events?per_page=10&cursor=abc', (string) $this->lastRequest()->getUri());
        self::assertSame($data, $result->data);
        self::assertTrue($result->hasNextPage());
        self::assertSame('next', $result->nextCursor());
    }

    public function testGetEncodesIdAndReturnsEvent(): void
    {
        $event = ['id' => 'a b@c', 'name' => 'Purchase'];
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => $event])]);

        self::assertSame($event, $bunce->V1->Events->get('a b@c'));
        self::assertSame('GET', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/events/a%20b%40c', (string) $this->lastRequest()->getUri());
    }

    public function testTriggerSendsPayloadAndReturnsSuccess(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => true])]);
        $payload = ['customer' => ['customer_id' => 'customer-1', 'email' => 'a@example.com'], 'purchased_at' => '2012-09-03T14:30:00Z'];

        self::assertTrue($bunce->V1->Events->trigger('event-1', $payload));
        self::assertSame('POST', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/events/trigger', (string) $this->lastRequest()->getUri());
        self::assertSame('{"event_id":"event-1","payload":{"customer":{"customer_id":"customer-1","email":"a@example.com"},"purchased_at":"2012-09-03T14:30:00Z"}}', (string) $this->lastRequest()->getBody());
    }

    public function testTriggerSendsAnEmptyPayloadAsAnObject(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true])]);
        self::assertTrue($bunce->V1->Events->trigger('event-1', []));
        self::assertSame('{"event_id":"event-1","payload":{}}', (string) $this->lastRequest()->getBody());
    }

    public function testDeleteSendsEventIdInBodyAndReturnsSuccess(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => true])]);

        self::assertTrue($bunce->V1->Events->delete('event-1'));
        self::assertSame('DELETE', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/events', (string) $this->lastRequest()->getUri());
        self::assertSame('{"event_id":"event-1"}', (string) $this->lastRequest()->getBody());
    }

    public function testGetRejectsUnsafeIdsWithoutSendingRequests(): void
    {
        foreach (['', '  ', '.', '..', 'a/b'] as $id) {
            $bunce = $this->bunce([]);
            try {
                $bunce->V1->Events->get($id);
                self::fail('Expected an invalid event ID to be rejected.');
            } catch (BunceInvalidArgumentException) {
                self::assertSame([], $this->requests());
            }
        }
    }

    public function testListOmitsQueryByDefault(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => []])]);
        $bunce->V1->Events->list();
        self::assertSame('https://api.bunce.so/v1/events', (string) $this->lastRequest()->getUri());
    }

    public function testMutationReturnsFalseWhenSuccessIsNotTrue(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => false]), $this->jsonResponse(['message' => 'ok'])]);
        self::assertFalse($bunce->V1->Events->trigger('event-1', ['email' => 'a@example.com']));
        self::assertFalse($bunce->V1->Events->delete('event-1'));
    }

    public function testArrayMethodsRejectAResponseWithoutData(): void
    {
        $calls = [
            'create' => static fn (Bunce $bunce): array => $bunce->V1->Events->create(['name' => 'signup', 'description' => 'Signed up', 'parameters' => []]),
            'get' => static fn (Bunce $bunce): array => $bunce->V1->Events->get('event-1'),
        ];

        foreach ($calls as $method => $call) {
            try {
                $call($this->bunce([$this->jsonResponse(['success' => true])]));
                self::fail(sprintf('Expected %s() to throw a BunceException.', $method));
            } catch (BunceException $exception) {
                self::assertSame('The Bunce API response has no data.', $exception->getMessage(), $method);
            }
        }
    }
}
