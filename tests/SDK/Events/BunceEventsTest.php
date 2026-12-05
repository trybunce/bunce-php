<?php

declare(strict_types=1);

namespace trybunce\Bunce\Tests\SDK\Events;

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
}
