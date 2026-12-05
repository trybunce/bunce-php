<?php

declare(strict_types=1);

namespace Bunce\Tests\Live;

use PHPUnit\Framework\Attributes\Group;

#[Group('live')]
final class SegmentsLiveTest extends LiveTestCase
{
    public function testListReturnsAList(): void
    {
        $segments = $this->bunce->Segments->list();

        self::assertGreaterThanOrEqual(0, count($segments));
    }

    public function testGetReturnsTheFirstListedSegment(): void
    {
        $id = $this->firstId($this->bunce->Segments->list(), 'id');

        $segment = $this->bunce->Segments->get($id);

        self::assertArrayHasKey('id', $segment);
    }
}
