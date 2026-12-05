<?php

declare(strict_types=1);

namespace trybunce\Bunce\Tests\Versions;

use trybunce\Bunce\SDK\Attributes\BunceAttributes;
use trybunce\Bunce\SDK\Broadcasts\BunceBroadcasts;
use trybunce\Bunce\SDK\Customers\BunceCustomers;
use trybunce\Bunce\SDK\Events\BunceEvents;
use trybunce\Bunce\SDK\Messaging\BunceMessaging;
use trybunce\Bunce\SDK\Segments\BunceSegments;
use trybunce\Bunce\Tests\TestCase;

final class BunceAPIV1Test extends TestCase
{
    public function testExposesCustomersResource(): void
    {
        $v1 = $this->bunce([])->V1;
        self::assertInstanceOf(BunceCustomers::class, $v1->__get('Customers'));
        self::assertSame($v1->__get('Customers'), $v1->__get('Customers'));
    }

    public function testExposesEventsResource(): void
    {
        $v1 = $this->bunce([])->V1;
        self::assertInstanceOf(BunceEvents::class, $v1->__get('Events'));
        self::assertSame($v1->__get('Events'), $v1->__get('Events'));
    }

    public function testExposesMessagingResource(): void
    {
        $v1 = $this->bunce([])->V1;
        self::assertInstanceOf(BunceMessaging::class, $v1->__get('Messaging'));
        self::assertSame($v1->__get('Messaging'), $v1->__get('Messaging'));
    }

    public function testExposesSegmentsResource(): void
    {
        $v1 = $this->bunce([])->V1;
        self::assertInstanceOf(BunceSegments::class, $v1->__get('Segments'));
        self::assertSame($v1->__get('Segments'), $v1->__get('Segments'));
    }

    public function testExposesAttributesResource(): void
    {
        $v1 = $this->bunce([])->V1;
        self::assertInstanceOf(BunceAttributes::class, $v1->__get('Attributes'));
        self::assertSame($v1->__get('Attributes'), $v1->__get('Attributes'));
    }

    public function testExposesBroadcastsResource(): void
    {
        $v1 = $this->bunce([])->V1;
        self::assertInstanceOf(BunceBroadcasts::class, $v1->__get('Broadcasts'));
        self::assertSame($v1->__get('Broadcasts'), $v1->__get('Broadcasts'));
    }
}
