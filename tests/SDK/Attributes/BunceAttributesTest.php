<?php

declare(strict_types=1);

namespace trybunce\Bunce\Tests\SDK\Attributes;

use trybunce\Bunce\Tests\TestCase;

final class BunceAttributesTest extends TestCase
{
    public function testCreate(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => ['id' => 'a1', 'name' => 'Birthday', 'data_type' => 'timestamp']])]);
        $result = $bunce->V1->Attributes->create(['name' => 'Birthday', 'data_type' => 'timestamp']);
        self::assertSame('POST', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/attributes', (string) $this->lastRequest()->getUri());
        self::assertSame('{"name":"Birthday","data_type":"timestamp"}', (string) $this->lastRequest()->getBody());
        self::assertSame(['id' => 'a1', 'name' => 'Birthday', 'data_type' => 'timestamp'], $result);
    }

}
