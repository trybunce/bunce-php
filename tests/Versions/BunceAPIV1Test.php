<?php

declare(strict_types=1);

namespace Bunce\Tests\Versions;

use Bunce\SDK\Attributes\BunceAttributes;
use Bunce\SDK\Broadcasts\BunceBroadcasts;
use Bunce\SDK\Customers\BunceCustomers;
use Bunce\SDK\Events\BunceEvents;
use Bunce\SDK\Messaging\BunceMessaging;
use Bunce\SDK\Segments\BunceSegments;
use Bunce\Tests\TestCase;
use Bunce\Versions\BunceAPIV1;

final class BunceAPIV1Test extends TestCase
{
    public function testExposesCustomersResource(): void
    {
        $v1 = new BunceAPIV1(['authentication' => ['secretKey' => self::SECRET_KEY]]);
        self::assertInstanceOf(BunceCustomers::class, $v1->__get('Customers'));
        self::assertSame($v1->__get('Customers'), $v1->__get('Customers'));
    }

    public function testExposesEventsResource(): void
    {
        $v1 = new BunceAPIV1(['authentication' => ['secretKey' => self::SECRET_KEY]]);
        self::assertInstanceOf(BunceEvents::class, $v1->__get('Events'));
        self::assertSame($v1->__get('Events'), $v1->__get('Events'));
    }

    public function testExposesMessagingResource(): void
    {
        $v1 = new BunceAPIV1(['authentication' => ['secretKey' => self::SECRET_KEY]]);
        self::assertInstanceOf(BunceMessaging::class, $v1->__get('Messaging'));
        self::assertSame($v1->__get('Messaging'), $v1->__get('Messaging'));
    }

    public function testExposesSegmentsResource(): void
    {
        $v1 = new BunceAPIV1(['authentication' => ['secretKey' => self::SECRET_KEY]]);
        self::assertInstanceOf(BunceSegments::class, $v1->__get('Segments'));
        self::assertSame($v1->__get('Segments'), $v1->__get('Segments'));
    }

    public function testExposesAttributesResource(): void
    {
        $v1 = new BunceAPIV1(['authentication' => ['secretKey' => self::SECRET_KEY]]);
        self::assertInstanceOf(BunceAttributes::class, $v1->__get('Attributes'));
        self::assertSame($v1->__get('Attributes'), $v1->__get('Attributes'));
    }

    public function testExposesBroadcastsResource(): void
    {
        $v1 = new BunceAPIV1(['authentication' => ['secretKey' => self::SECRET_KEY]]);
        self::assertInstanceOf(BunceBroadcasts::class, $v1->__get('Broadcasts'));
        self::assertSame($v1->__get('Broadcasts'), $v1->__get('Broadcasts'));
    }
}
