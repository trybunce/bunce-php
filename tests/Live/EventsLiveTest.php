<?php

declare(strict_types=1);

namespace Bunce\Tests\Live;

use Bunce\SDK\BuncePaginatedResult;
use PHPUnit\Framework\Attributes\Group;

#[Group('live')]
final class EventsLiveTest extends LiveTestCase
{
    public function testListReturnsAPage(): void
    {
        $page = $this->bunce->Events->list();

        self::assertInstanceOf(BuncePaginatedResult::class, $page);
        self::assertSame($page->count(), count($page->data));
    }

    public function testGetReturnsTheFirstListedEvent(): void
    {
        $id = $this->firstId($this->bunce->Events->list(), 'id');

        $event = $this->bunce->Events->get($id);

        self::assertArrayHasKey('id', $event);
    }
}
