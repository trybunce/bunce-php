<?php

declare(strict_types=1);

namespace trybunce\Bunce\Tests\SDK\Attributes;

use trybunce\Bunce\Bunce;
use trybunce\Bunce\Exceptions\BunceException;
use trybunce\Bunce\Tests\TestCase;

final class BunceAttributesTest extends TestCase
{
    public function testCreate(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => ['id' => 'a1', 'name' => 'Birthday', 'data_type' => 'timestamp']])]);
        $result = $bunce->V1->Attributes->create(['name' => 'Birthday', 'data_type' => 'timestamp']);
        self::assertSame('POST', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/attributes', (string) $this->lastRequest()->getUri());
        self::assertSame('{"name":"Birthday","data_type":"timestamp"}', (string) $this->lastRequest()->getBody());
        self::assertSame(['id' => 'a1', 'name' => 'Birthday', 'data_type' => 'timestamp'], $result);
    }

    public function testList(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => [['id' => 'a1', 'name' => 'Birthday', 'data_type' => 'timestamp']], 'meta' => ['has_next_page' => true, 'next_page_cursor' => 'next']])]);
        $result = $bunce->V1->Attributes->list(['per_page' => 5, 'cursor' => 'first']);
        self::assertSame('GET', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/attributes?per_page=5&cursor=first', (string) $this->lastRequest()->getUri());
        self::assertSame([['id' => 'a1', 'name' => 'Birthday', 'data_type' => 'timestamp']], $result->data);
        self::assertSame('next', $result->nextCursor());
    }

    public function testUpdate(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => ['id' => 'a1', 'name' => 'New name', 'data_type' => 'text']])]);
        $result = $bunce->V1->Attributes->update('a @1', ['name' => 'New name']);
        self::assertSame('PATCH', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/attributes/a%20%401', (string) $this->lastRequest()->getUri());
        self::assertSame('{"name":"New name"}', (string) $this->lastRequest()->getBody());
        self::assertSame(['id' => 'a1', 'name' => 'New name', 'data_type' => 'text'], $result);
    }

    public function testDelete(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => true]), $this->jsonResponse(['success' => false])]);
        self::assertTrue($bunce->V1->Attributes->delete('a @1'));
        self::assertSame('DELETE', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/attributes/a%20%401', (string) $this->lastRequest()->getUri());
        self::assertSame('', (string) $this->lastRequest()->getBody());
        self::assertFalse($bunce->V1->Attributes->delete('a1'));
    }

    public function testSetCustomerValues(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => ['saved' => [['id' => 'a1']], 'errors' => ['1' => 'Invalid value']]])]);
        $result = $bunce->V1->Attributes->setCustomerValues([
            ['id' => 'a1', 'customer_email' => 'user@example.com', 'value' => 'Developer'],
            ['id' => 'a2', 'customer_id' => 'c1', 'value' => 'bad'],
        ]);
        self::assertSame('POST', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/attributes/customers', (string) $this->lastRequest()->getUri());
        self::assertSame('{"attributes":[{"id":"a1","customer_email":"user@example.com","value":"Developer"},{"id":"a2","customer_id":"c1","value":"bad"}]}', (string) $this->lastRequest()->getBody());
        self::assertSame([['id' => 'a1']], $result->saved);
        self::assertSame([1 => 'Invalid value'], $result->errors);
        self::assertTrue($result->hasErrors());
    }

    public function testUpdateRejectsUnsafeIds(): void
    {
        foreach (['', 'a/b'] as $id) {
            $bunce = $this->bunce([]);
            try {
                $bunce->V1->Attributes->update($id, ['name' => 'x']);
                self::fail('Unsafe attribute ID must be rejected.');
            } catch (\trybunce\Bunce\Exceptions\BunceInvalidArgumentException $exception) {
                self::assertSame([], $this->requests());
            }
        }
    }

    public function testDeleteRejectsUnsafeIds(): void
    {
        foreach (['', 'a/b'] as $id) {
            $bunce = $this->bunce([]);
            try {
                $bunce->V1->Attributes->delete($id);
                self::fail('Unsafe attribute ID must be rejected.');
            } catch (\trybunce\Bunce\Exceptions\BunceInvalidArgumentException $exception) {
                self::assertSame([], $this->requests());
            }
        }
    }

    public function testListHasNoDefaultQuery(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => []])]);
        $bunce->V1->Attributes->list();
        self::assertSame('https://api.bunce.so/v1/attributes', (string) $this->lastRequest()->getUri());
    }

    public function testSetCustomerValuesWithEmbeddedCustomer(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => ['saved' => [], 'errors' => []]])]);
        $result = $bunce->V1->Attributes->setCustomerValues([
            ['id' => 'a1', 'value' => 'Developer', 'customer' => ['customer_id' => 'c1', 'email' => 'user@example.com']],
        ]);
        self::assertSame('{"attributes":[{"id":"a1","value":"Developer","customer":{"customer_id":"c1","email":"user@example.com"}}]}', (string) $this->lastRequest()->getBody());
        self::assertFalse($result->hasErrors());
    }

    public function testArrayMethodsRejectAResponseWithoutData(): void
    {
        $calls = [
            'create' => static fn (Bunce $bunce): array => $bunce->V1->Attributes->create(['name' => 'Birthday', 'data_type' => 'timestamp']),
            'update' => static fn (Bunce $bunce): array => $bunce->V1->Attributes->update('a1', ['name' => 'New name']),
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
