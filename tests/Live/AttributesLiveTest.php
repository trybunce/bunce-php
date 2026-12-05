<?php

declare(strict_types=1);

namespace Bunce\Tests\Live;

use Bunce\SDK\BuncePaginatedResult;
use PHPUnit\Framework\Attributes\Group;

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
