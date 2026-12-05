<?php

declare(strict_types=1);

namespace Bunce\Tests\Live;

use Bunce\SDK\BuncePaginatedResult;
use PHPUnit\Framework\Attributes\Group;

#[Group('live')]
final class CustomersLiveTest extends LiveTestCase
{
    public function testListReturnsAPage(): void
    {
        $page = $this->bunce->Customers->list();

        self::assertInstanceOf(BuncePaginatedResult::class, $page);
        self::assertSame($page->count(), count($page->data));
    }

    public function testGetReturnsTheFirstListedCustomer(): void
    {
        $id = $this->firstId($this->bunce->Customers->list(), 'customer_id');

        $customer = $this->bunce->Customers->get($id);

        self::assertArrayHasKey('customer_id', $customer);
    }

    public function testGetDevicesReturnsAListForTheFirstListedCustomer(): void
    {
        $id = $this->firstId($this->bunce->Customers->list(), 'customer_id');

        $devices = $this->bunce->Customers->getDevices($id);

        self::assertGreaterThanOrEqual(0, count($devices));
    }
}
