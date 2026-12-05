<?php

declare(strict_types=1);

namespace trybunce\Bunce\Tests\SDK\Customers;

use trybunce\Bunce\Bunce;
use trybunce\Bunce\Exceptions\BunceException;
use trybunce\Bunce\Tests\TestCase;

final class BunceCustomersTest extends TestCase
{
    public function testCreateSendsTheExpectedRequest(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => ['customer_id' => '0000']])]);
        $bunce->V1->Customers->create(['customer_id' => '0000', 'email' => 'a@example.com', 'first_name' => 'A', 'last_name' => 'B', 'phone_no' => '+2348100000000']);
        self::assertSame('POST', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/customers', (string) $this->lastRequest()->getUri());
        self::assertSame('{"customer_id":"0000","email":"a@example.com","first_name":"A","last_name":"B","phone_no":"+2348100000000"}', (string) $this->lastRequest()->getBody());
    }

    public function testCreateReturnsTheApiResult(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => ['customer_id' => '0000']])]);
        self::assertSame(['customer_id' => '0000'], $bunce->V1->Customers->create(['customer_id' => '0000', 'email' => 'a@example.com', 'first_name' => 'A', 'last_name' => 'B', 'phone_no' => '+2348100000000']));
    }

    public function testBulkCreateSendsTheExpectedRequest(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => [['customer_id' => '0000']]])]);
        $bunce->V1->Customers->bulkCreate([['customer_id' => '0000', 'email' => 'a@example.com', 'first_name' => 'A', 'last_name' => 'B', 'phone_no' => '+2348100000000']]);
        self::assertSame('POST', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/customers/bulk', (string) $this->lastRequest()->getUri());
        self::assertSame('{"customers":[{"customer_id":"0000","email":"a@example.com","first_name":"A","last_name":"B","phone_no":"+2348100000000"}]}', (string) $this->lastRequest()->getBody());
    }

    public function testBulkCreateReturnsTheApiResult(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => [['customer_id' => '0000']]])]);
        self::assertSame([['customer_id' => '0000']], $bunce->V1->Customers->bulkCreate([['customer_id' => '0000', 'email' => 'a@example.com', 'first_name' => 'A', 'last_name' => 'B', 'phone_no' => '+2348100000000']]));
    }

    public function testGetSendsTheExpectedRequest(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => ['customer_id' => '0000']])]);
        $bunce->V1->Customers->get('a b@c');
        self::assertSame('GET', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/customers/a%20b%40c', (string) $this->lastRequest()->getUri());
        self::assertSame('', (string) $this->lastRequest()->getBody());
    }

    public function testGetReturnsTheApiResult(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => ['customer_id' => '0000']])]);
        self::assertSame(['customer_id' => '0000'], $bunce->V1->Customers->get('a b@c'));
    }

    public function testGetRejectsUnsafeCustomerIds(): void
    {
        foreach (['', 'a/b'] as $customerId) {
            $bunce = $this->bunce([]);
            try {
                $bunce->V1->Customers->get($customerId);
                self::fail('Expected an invalid customer ID exception.');
            } catch (\trybunce\Bunce\Exceptions\BunceInvalidArgumentException $exception) {
                self::assertSame([], $this->requests());
            }
        }
    }

    public function testUpdateSendsTheExpectedRequest(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true])]);
        $bunce->V1->Customers->update('a b@c', ['first_name' => 'Ada']);
        self::assertSame('PUT', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/customers/a%20b%40c', (string) $this->lastRequest()->getUri());
        self::assertSame('{"first_name":"Ada"}', (string) $this->lastRequest()->getBody());
    }

    public function testUpdateReturnsTheApiResult(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true])]);
        self::assertSame(true, $bunce->V1->Customers->update('a b@c', ['first_name' => 'Ada']));
    }

    public function testUpdateRejectsUnsafeCustomerIds(): void
    {
        foreach (['', 'a/b'] as $customerId) {
            $bunce = $this->bunce([]);
            try {
                $bunce->V1->Customers->update($customerId, ['first_name' => 'Ada']);
                self::fail('Expected an invalid customer ID exception.');
            } catch (\trybunce\Bunce\Exceptions\BunceInvalidArgumentException $exception) {
                self::assertSame([], $this->requests());
            }
        }
    }

    public function testBulkUpdateSendsTheExpectedRequest(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => [['customer_id' => '0000']]])]);
        $bunce->V1->Customers->bulkUpdate([['customer_id' => '0000', 'first_name' => 'Ada']]);
        self::assertSame('PUT', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/customers/bulk-update', (string) $this->lastRequest()->getUri());
        self::assertSame('{"customers":[{"customer_id":"0000","first_name":"Ada"}]}', (string) $this->lastRequest()->getBody());
    }

    public function testBulkUpdateReturnsTheApiResult(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => [['customer_id' => '0000']]])]);
        self::assertSame([['customer_id' => '0000']], $bunce->V1->Customers->bulkUpdate([['customer_id' => '0000', 'first_name' => 'Ada']]));
    }

    public function testCreateDevicesSendsTheExpectedRequest(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => [['customer_id' => '0000']]])]);
        $bunce->V1->Customers->createDevices('a b@c', [['device_type' => 'ios', 'device_token' => 'token']]);
        self::assertSame('POST', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/customers/a%20b%40c/devices', (string) $this->lastRequest()->getUri());
        self::assertSame('{"devices":[{"device_type":"ios","device_token":"token"}]}', (string) $this->lastRequest()->getBody());
    }

    public function testCreateDevicesReturnsTheApiResult(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => [['customer_id' => '0000']]])]);
        self::assertSame([['customer_id' => '0000']], $bunce->V1->Customers->createDevices('a b@c', [['device_type' => 'ios', 'device_token' => 'token']]));
    }

    public function testCreateDevicesRejectsUnsafeCustomerIds(): void
    {
        foreach (['', 'a/b'] as $customerId) {
            $bunce = $this->bunce([]);
            try {
                $bunce->V1->Customers->createDevices($customerId, [['device_type' => 'ios', 'device_token' => 'token']]);
                self::fail('Expected an invalid customer ID exception.');
            } catch (\trybunce\Bunce\Exceptions\BunceInvalidArgumentException $exception) {
                self::assertSame([], $this->requests());
            }
        }
    }

    public function testGetDevicesSendsTheExpectedRequest(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => [['customer_id' => '0000']]])]);
        $bunce->V1->Customers->getDevices('a b@c');
        self::assertSame('GET', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/customers/a%20b%40c/devices', (string) $this->lastRequest()->getUri());
        self::assertSame('', (string) $this->lastRequest()->getBody());
    }

    public function testGetDevicesReturnsTheApiResult(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => [['customer_id' => '0000']]])]);
        self::assertSame([['customer_id' => '0000']], $bunce->V1->Customers->getDevices('a b@c'));
    }

    public function testGetDevicesRejectsUnsafeCustomerIds(): void
    {
        foreach (['', 'a/b'] as $customerId) {
            $bunce = $this->bunce([]);
            try {
                $bunce->V1->Customers->getDevices($customerId);
                self::fail('Expected an invalid customer ID exception.');
            } catch (\trybunce\Bunce\Exceptions\BunceInvalidArgumentException $exception) {
                self::assertSame([], $this->requests());
            }
        }
    }

    public function testUpdateDeviceSendsTheExpectedRequest(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => ['customer_id' => '0000']])]);
        $bunce->V1->Customers->updateDevice('a b@c', ['current_device_token' => 'old', 'device_token' => 'new']);
        self::assertSame('PATCH', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/customers/a%20b%40c/devices', (string) $this->lastRequest()->getUri());
        self::assertSame('{"current_device_token":"old","device_token":"new"}', (string) $this->lastRequest()->getBody());
    }

    public function testUpdateDeviceReturnsTheApiResult(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => ['customer_id' => '0000']])]);
        self::assertSame(['customer_id' => '0000'], $bunce->V1->Customers->updateDevice('a b@c', ['current_device_token' => 'old', 'device_token' => 'new']));
    }

    public function testUpdateDeviceRejectsUnsafeCustomerIds(): void
    {
        foreach (['', 'a/b'] as $customerId) {
            $bunce = $this->bunce([]);
            try {
                $bunce->V1->Customers->updateDevice($customerId, ['current_device_token' => 'old', 'device_token' => 'new']);
                self::fail('Expected an invalid customer ID exception.');
            } catch (\trybunce\Bunce\Exceptions\BunceInvalidArgumentException $exception) {
                self::assertSame([], $this->requests());
            }
        }
    }

    public function testListSendsFiltersAndReadsNestedResults(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => [
            'data' => [['customer_id' => '0000']],
            'meta' => ['has_next_page' => true, 'next_page_cursor' => 'next'],
        ]])]);
        $result = $bunce->V1->Customers->list(['per_page' => 2, 'cursor' => 'next']);
        self::assertSame('GET', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/customers?per_page=2&cursor=next', (string) $this->lastRequest()->getUri());
        self::assertSame([['customer_id' => '0000']], $result->data);
        self::assertTrue($result->hasNextPage());
        self::assertSame('next', $result->nextCursor());
    }

    public function testListDoesNotSendAnEmptyQuery(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => ['data' => []]])]);
        $result = $bunce->V1->Customers->list();
        self::assertSame('https://api.bunce.so/v1/customers', (string) $this->lastRequest()->getUri());
        self::assertFalse($result->hasNextPage());
    }

    public function testListJoinsCustomerIds(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => ['data' => []]])]);
        $bunce->V1->Customers->list(['customer_ids' => ['0000', '1111']]);
        self::assertSame('customer_ids=0000%2C1111', $this->lastRequest()->getUri()->getQuery());
    }

    public function testListJoinsEmails(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => ['data' => []]])]);
        $bunce->V1->Customers->list(['emails' => ['a@example.com', 'b@example.com']]);
        self::assertSame('emails=a%40example.com%2Cb%40example.com', $this->lastRequest()->getUri()->getQuery());
    }

    public function testListPassesCustomerIdsStringThrough(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => ['data' => []]])]);
        $bunce->V1->Customers->list(['customer_ids' => '0000,1111']);
        self::assertSame('customer_ids=0000%2C1111', $this->lastRequest()->getUri()->getQuery());
    }

    public function testCreateSendsDevices(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => []])]);
        $bunce->V1->Customers->create(['customer_id' => '0000', 'first_name' => 'A', 'last_name' => 'B', 'phone_no' => '+2348100000000', 'devices' => [['device_type' => 'ios', 'device_token' => 'token']]]);
        self::assertSame('{"customer_id":"0000","first_name":"A","last_name":"B","phone_no":"+2348100000000","devices":[{"device_type":"ios","device_token":"token"}]}', (string) $this->lastRequest()->getBody());
    }

    public function testBulkUpdateAcceptsAnEmailWithoutCustomerId(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => []])]);
        $bunce->V1->Customers->bulkUpdate([['email' => 'ada@example.com', 'first_name' => 'Ada']]);
        self::assertSame('{"customers":[{"email":"ada@example.com","first_name":"Ada"}]}', (string) $this->lastRequest()->getBody());
    }

    public function testArrayMethodsRejectAResponseWithoutData(): void
    {
        $customer = ['customer_id' => '0000', 'first_name' => 'A', 'last_name' => 'B', 'phone_no' => '+2348100000000'];
        $device = ['device_type' => 'ios', 'device_token' => 'token'];
        $calls = [
            'create' => static fn (Bunce $bunce): array => $bunce->V1->Customers->create($customer),
            'bulkCreate' => static fn (Bunce $bunce): array => $bunce->V1->Customers->bulkCreate([$customer]),
            'get' => static fn (Bunce $bunce): array => $bunce->V1->Customers->get('0000'),
            'bulkUpdate' => static fn (Bunce $bunce): array => $bunce->V1->Customers->bulkUpdate([$customer]),
            'createDevices' => static fn (Bunce $bunce): array => $bunce->V1->Customers->createDevices('0000', [$device]),
            'getDevices' => static fn (Bunce $bunce): array => $bunce->V1->Customers->getDevices('0000'),
            'updateDevice' => static fn (Bunce $bunce): array => $bunce->V1->Customers->updateDevice('0000', ['current_device_token' => 'token']),
        ];

        foreach ($calls as $method => $call) {
            try {
                $call($this->bunce([$this->jsonResponse(['success' => true])]));
                self::fail(sprintf('Expected %s() to throw a BunceException.', $method));
            } catch (BunceException $exception) {
                self::assertSame('The Bunce API response has no data.', $exception->getMessage(), $method);
            }
        }
    }
}
