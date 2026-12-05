<?php

declare(strict_types=1);

namespace trybunce\Bunce\Tests\Live;

use PHPUnit\Framework\Attributes\Group;
use trybunce\Bunce\SDK\BuncePaginatedResult;

#[Group('live')]
final class BroadcastsLiveTest extends LiveTestCase
{
    public function testListReturnsAPage(): void
    {
        $page = $this->bunce->V1->Broadcasts->list();

        self::assertInstanceOf(BuncePaginatedResult::class, $page);
        self::assertSame($page->count(), count($page->data));
    }

    public function testGetReturnsTheFirstListedBroadcast(): void
    {
        $id = $this->firstId($this->bunce->V1->Broadcasts->list(), 'id');

        $broadcast = $this->bunce->V1->Broadcasts->get($id);

        self::assertArrayHasKey('id', $broadcast);
    }

    public function testListLogsReturnsAPage(): void
    {
        $page = $this->bunce->V1->Broadcasts->listLogs();

        self::assertInstanceOf(BuncePaginatedResult::class, $page);
        self::assertSame($page->count(), count($page->data));
    }
}
