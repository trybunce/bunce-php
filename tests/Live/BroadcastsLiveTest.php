<?php

declare(strict_types=1);

namespace Bunce\Tests\Live;

use Bunce\SDK\BuncePaginatedResult;
use PHPUnit\Framework\Attributes\Group;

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
