<?php

declare(strict_types=1);

namespace trybunce\Bunce\Tests\Live;

use PHPUnit\Framework\Attributes\Group;
use trybunce\Bunce\SDK\BuncePaginatedResult;

#[Group('live')]
final class AttributesLiveTest extends LiveTestCase
{
    public function testListReturnsAPage(): void
    {
        $page = $this->bunce->V1->Attributes->list();

        self::assertInstanceOf(BuncePaginatedResult::class, $page);
        self::assertSame($page->count(), count($page->data));
    }
}
