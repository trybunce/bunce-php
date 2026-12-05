<?php

declare(strict_types=1);

namespace trybunce\Bunce\Tests\Live;

use PHPUnit\Framework\Attributes\Group;

#[Group('live')]
final class SegmentsLiveTest extends LiveTestCase
{
    public function testListReturnsAList(): void
    {
        $segments = $this->bunce->V1->Segments->list();

        self::assertGreaterThanOrEqual(0, count($segments));
    }

    public function testGetReturnsTheFirstListedSegment(): void
    {
        $id = $this->firstId($this->bunce->V1->Segments->list(), 'id');

        $segment = $this->bunce->V1->Segments->get($id);

        self::assertArrayHasKey('id', $segment);
    }
}
