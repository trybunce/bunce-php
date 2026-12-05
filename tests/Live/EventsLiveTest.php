<?php

declare(strict_types=1);

namespace trybunce\Bunce\Tests\Live;

use PHPUnit\Framework\Attributes\Group;
use trybunce\Bunce\SDK\BuncePaginatedResult;

#[Group('live')]
final class EventsLiveTest extends LiveTestCase
{
    public function testListReturnsAPage(): void
    {
        $page = $this->bunce->V1->Events->list();

        self::assertInstanceOf(BuncePaginatedResult::class, $page);
        self::assertSame($page->count(), count($page->data));
    }

    public function testGetReturnsTheFirstListedEvent(): void
    {
        $id = $this->firstId($this->bunce->V1->Events->list(), 'id');

        $event = $this->bunce->V1->Events->get($id);

        self::assertArrayHasKey('id', $event);
    }
}
