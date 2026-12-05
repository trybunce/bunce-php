<?php

declare(strict_types=1);

namespace trybunce\Bunce\Tests\SDK\Messaging;

use trybunce\Bunce\Tests\TestCase;

final class BunceMessagingTest extends TestCase
{
    public function testCreateTemplate(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => ['id' => 'template-1']])]);
        $result = $bunce->V1->Messaging->createTemplate(['subject' => 'Code', 'message' => 'Your code is {{code}}', 'channel' => 'sms']);
        self::assertSame('POST', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/messaging/transactional/templates', (string) $this->lastRequest()->getUri());
        self::assertSame('{"subject":"Code","message":"Your code is {{code}}","channel":"sms"}', (string) $this->lastRequest()->getBody());
        self::assertSame(['id' => 'template-1'], $result);
    }

}
