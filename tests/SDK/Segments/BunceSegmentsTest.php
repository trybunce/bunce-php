<?php

declare(strict_types=1);

namespace trybunce\Bunce\Tests\SDK\Segments;

use trybunce\Bunce\Tests\TestCase;

final class BunceSegmentsTest extends TestCase
{
    public function testCreateSendsSegmentAndReturnsData(): void
    {
        $segment = ['name' => 'Loyal', 'description' => 'Members', 'add_all_customers' => true];
        $data = ['id' => 'seg-1', 'name' => 'Loyal'];
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => $data])]);
        self::assertSame($data, $bunce->V1->Segments->create($segment));
        self::assertSame('POST', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/segments', (string) $this->lastRequest()->getUri());
        self::assertSame('{"name":"Loyal","description":"Members","add_all_customers":true}', (string) $this->lastRequest()->getBody());
    }
    public function testListSendsQueryAndReturnsData(): void
    {
        $data = [['id' => 'seg-1', 'name' => 'Loyal']];
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => $data])]);
        self::assertSame($data, $bunce->V1->Segments->list(['page' => 2, 'per_page' => 10]));
        self::assertSame('GET', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/segments?page=2&per_page=10', (string) $this->lastRequest()->getUri());
    }
    public function testGetEncodesIdAndReturnsData(): void
    {
        $data = ['id' => 'a b@c', 'name' => 'Loyal'];
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => $data])]);
        self::assertSame($data, $bunce->V1->Segments->get('a b@c'));
        self::assertSame('GET', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/segments/a%20b%40c', (string) $this->lastRequest()->getUri());
    }
    public function testUpdateSendsPatchAndReturnsData(): void
    {
        $data = ['id' => 'a b@c', 'name' => 'New'];
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => $data])]);
        self::assertSame($data, $bunce->V1->Segments->update('a b@c', ['name' => 'New']));
        self::assertSame('PATCH', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/segments/a%20b%40c', (string) $this->lastRequest()->getUri());
        self::assertSame('{"name":"New"}', (string) $this->lastRequest()->getBody());
    }
    public function testAddCustomersSendsObjectsAndReturnsSuccess(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => null])]);
        self::assertTrue($bunce->V1->Segments->addCustomers('a b@c', [['customer_id' => 'c-1', 'email' => 'a@example.com']]));
        self::assertSame('POST', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/segments/a%20b%40c/customers', (string) $this->lastRequest()->getUri());
        self::assertSame('{"customers":[{"customer_id":"c-1","email":"a@example.com"}]}', (string) $this->lastRequest()->getBody());
    }
    public function testAddAllCustomersSendsEmptyObjectAndReturnsSuccess(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => null])]);
        self::assertTrue($bunce->V1->Segments->addAllCustomers('a b@c'));
        self::assertSame('POST', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/segments/a%20b%40c/all-customers', (string) $this->lastRequest()->getUri());
        self::assertSame('{}', (string) $this->lastRequest()->getBody());
    }
    public function testRemoveCustomersSendsIdsAndReturnsSuccess(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => null])]);
        self::assertTrue($bunce->V1->Segments->removeCustomers('a b@c', ['c-1', 'a@example.com']));
        self::assertSame('DELETE', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/segments/a%20b%40c/customers', (string) $this->lastRequest()->getUri());
        self::assertSame('{"customers":["c-1","a@example.com"]}', (string) $this->lastRequest()->getBody());
    }
}
