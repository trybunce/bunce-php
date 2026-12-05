<?php

declare(strict_types=1);

namespace trybunce\Bunce\Tests\Live;

use PHPUnit\Framework\Attributes\Group;
use trybunce\Bunce\SDK\BuncePaginatedResult;

#[Group('live')]
final class CustomersLiveTest extends LiveTestCase
{
    public function testListReturnsAPage(): void
    {
        $page = $this->bunce->V1->Customers->list();

        self::assertInstanceOf(BuncePaginatedResult::class, $page);
        self::assertSame($page->count(), count($page->data));
    }

    public function testGetReturnsTheFirstListedCustomer(): void
    {
        $id = $this->firstId($this->bunce->V1->Customers->list(), 'customer_id');

        $customer = $this->bunce->V1->Customers->get($id);

        self::assertArrayHasKey('customer_id', $customer);
    }

    public function testGetDevicesReturnsAListForTheFirstListedCustomer(): void
    {
        $id = $this->firstId($this->bunce->V1->Customers->list(), 'customer_id');

        $devices = $this->bunce->V1->Customers->getDevices($id);

        self::assertGreaterThanOrEqual(0, count($devices));
    }
}
