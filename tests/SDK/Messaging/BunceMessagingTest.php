<?php

declare(strict_types=1);

namespace trybunce\Bunce\Tests\SDK\Messaging;

use trybunce\Bunce\Bunce;
use trybunce\Bunce\Exceptions\BunceException;
use trybunce\Bunce\Tests\TestCase;

final class BunceMessagingTest extends TestCase
{
    public function testCreateTemplate(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => ['id' => 'template-1']])]);
        $result = $bunce->V1->Messaging->createTemplate(['subject' => 'Code', 'message' => 'Your code is {{code}}', 'channel' => 'sms']);
        self::assertSame('POST', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/messaging/transactional/templates', (string) $this->lastRequest()->getUri());
        self::assertSame('{"subject":"Code","message":"Your code is {{code}}","channel":"sms"}', (string) $this->lastRequest()->getBody());
        self::assertSame(['id' => 'template-1'], $result);
    }

    public function testListTemplates(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => [['id' => 'item-1']], 'meta' => ['has_next_page' => true, 'next_page_cursor' => 'next']])]);
        $result = $bunce->V1->Messaging->listTemplates(['per_page' => 5, 'cursor' => 'first']);
        self::assertSame('GET', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/messaging/transactional/templates?per_page=5&cursor=first', (string) $this->lastRequest()->getUri());
        self::assertSame([['id' => 'item-1']], $result->data);
        self::assertSame('next', $result->nextCursor());
    }

    public function testList(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => [['id' => 'item-1']], 'meta' => ['has_next_page' => true, 'next_page_cursor' => 'next']])]);
        $result = $bunce->V1->Messaging->list(['per_page' => 5, 'cursor' => 'first']);
        self::assertSame('GET', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/messaging/transactional?per_page=5&cursor=first', (string) $this->lastRequest()->getUri());
        self::assertSame([['id' => 'item-1']], $result->data);
        self::assertSame('next', $result->nextCursor());
    }

    public function testGetTemplate(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => ['id' => 'item-1']])]);
        $result = $bunce->V1->Messaging->getTemplate('item @1');
        self::assertSame('GET', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/messaging/transactional/templates/item%20%401', (string) $this->lastRequest()->getUri());
        self::assertSame(['id' => 'item-1'], $result);
    }

    public function testGet(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => ['id' => 'item-1']])]);
        $result = $bunce->V1->Messaging->get('item @1');
        self::assertSame('GET', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/messaging/transactional/item%20%401', (string) $this->lastRequest()->getUri());
        self::assertSame(['id' => 'item-1'], $result);
    }

    public function testSendEmail(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true]), $this->jsonResponse(['success' => false])]);
        self::assertTrue($bunce->V1->Messaging->sendEmail(['email' => 'user@example.com', 'subject' => 'Code', 'text' => '1234']));
        self::assertSame('POST', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/messaging/transactional/send/email', (string) $this->lastRequest()->getUri());
        self::assertSame('{"email":"user@example.com","subject":"Code","text":"1234"}', (string) $this->lastRequest()->getBody());
        self::assertFalse($bunce->V1->Messaging->sendEmail(['email' => 'user@example.com', 'subject' => 'Code', 'text' => '1234']));
    }

    public function testSendSms(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true]), $this->jsonResponse(['success' => false])]);
        self::assertTrue($bunce->V1->Messaging->sendSms(['phone_no' => '+2348100000000', 'message' => 'Hello']));
        self::assertSame('POST', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/messaging/transactional/send/sms', (string) $this->lastRequest()->getUri());
        self::assertSame('{"phone_no":"+2348100000000","message":"Hello"}', (string) $this->lastRequest()->getBody());
        self::assertFalse($bunce->V1->Messaging->sendSms(['phone_no' => '+2348100000000', 'message' => 'Hello']));
    }

    public function testSendPushNotification(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true]), $this->jsonResponse(['success' => false])]);
        self::assertTrue($bunce->V1->Messaging->sendPushNotification(['customer_id' => '1', 'title' => 'Hi', 'provider' => 'firebase']));
        self::assertSame('POST', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/messaging/transactional/send/push-notification', (string) $this->lastRequest()->getUri());
        self::assertSame('{"customer_id":"1","title":"Hi","provider":"firebase"}', (string) $this->lastRequest()->getBody());
        self::assertFalse($bunce->V1->Messaging->sendPushNotification(['customer_id' => '1', 'title' => 'Hi', 'provider' => 'firebase']));
    }

    public function testSendWhatsapp(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true]), $this->jsonResponse(['success' => false])]);
        self::assertTrue($bunce->V1->Messaging->sendWhatsapp(['phone_no' => '+2348100000000', 'whatsapp_template_id' => 't1']));
        self::assertSame('POST', $this->lastRequest()->getMethod());
        self::assertSame('https://api.bunce.so/v1/messaging/transactional/send/whatsapp', (string) $this->lastRequest()->getUri());
        self::assertSame('{"phone_no":"+2348100000000","whatsapp_template_id":"t1"}', (string) $this->lastRequest()->getBody());
        self::assertFalse($bunce->V1->Messaging->sendWhatsapp(['phone_no' => '+2348100000000', 'whatsapp_template_id' => 't1']));
    }

    public function testGetTemplateRejectsUnsafeIds(): void
    {
        foreach (['', 'a/b'] as $id) {
            $bunce = $this->bunce([]);
            try {
                $bunce->V1->Messaging->getTemplate($id);
                self::fail('Unsafe template ID must be rejected.');
            } catch (\trybunce\Bunce\Exceptions\BunceInvalidArgumentException $exception) {
                self::assertSame([], $this->requests());
            }
        }
    }

    public function testGetRejectsUnsafeIds(): void
    {
        foreach (['', 'a/b'] as $id) {
            $bunce = $this->bunce([]);
            try {
                $bunce->V1->Messaging->get($id);
                self::fail('Unsafe message ID must be rejected.');
            } catch (\trybunce\Bunce\Exceptions\BunceInvalidArgumentException $exception) {
                self::assertSame([], $this->requests());
            }
        }
    }

    public function testListTemplatesHasNoDefaultQuery(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => []])]);
        $bunce->V1->Messaging->listTemplates();
        self::assertSame('https://api.bunce.so/v1/messaging/transactional/templates', (string) $this->lastRequest()->getUri());
    }

    public function testListHasNoDefaultQuery(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true, 'data' => []])]);
        $bunce->V1->Messaging->list();
        self::assertSame('https://api.bunce.so/v1/messaging/transactional', (string) $this->lastRequest()->getUri());
    }

    public function testSendEmailFromTemplateWithVariables(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true])]);
        self::assertTrue($bunce->V1->Messaging->sendEmail([
            'email' => 'user@example.com', 'template_id' => 't1', 'variables' => ['code' => '1234'],
        ]));
        self::assertSame('{"email":"user@example.com","template_id":"t1","variables":{"code":"1234"}}', (string) $this->lastRequest()->getBody());
    }

    public function testSendSmsWithEmbeddedCustomer(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true])]);
        self::assertTrue($bunce->V1->Messaging->sendSms([
            'message' => 'Hello', 'customer' => ['customer_id' => 'c1', 'phone_no' => '+2348100000000'],
        ]));
        self::assertSame('{"message":"Hello","customer":{"customer_id":"c1","phone_no":"+2348100000000"}}', (string) $this->lastRequest()->getBody());
    }

    public function testSendWhatsappWithoutPhoneForExistingCustomer(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true])]);
        self::assertTrue($bunce->V1->Messaging->sendWhatsapp([
            'customer_id' => 'c1', 'whatsapp_template_id' => 't1',
        ]));
        self::assertSame('{"customer_id":"c1","whatsapp_template_id":"t1"}', (string) $this->lastRequest()->getBody());
    }

    public function testSendEmailWithEmptyVariables(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true])]);
        $bunce->V1->Messaging->sendEmail(['template_id' => 't1', 'variables' => []]);
        self::assertSame('{"template_id":"t1","variables":{}}', (string) $this->lastRequest()->getBody());
    }

    public function testSendSmsWithEmptyAndPopulatedVariables(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true]), $this->jsonResponse(['success' => true])]);
        $bunce->V1->Messaging->sendSms(['template_id' => 't1', 'variables' => []]);
        self::assertSame('{"template_id":"t1","variables":{}}', (string) $this->lastRequest()->getBody());
        $bunce->V1->Messaging->sendSms(['template_id' => 't1', 'variables' => ['code' => '1234']]);
        self::assertSame('{"template_id":"t1","variables":{"code":"1234"}}', (string) $this->lastRequest()->getBody());
    }

    public function testSendWhatsappWithEmptyAndPopulatedVariables(): void
    {
        $bunce = $this->bunce([$this->jsonResponse(['success' => true]), $this->jsonResponse(['success' => true])]);
        $bunce->V1->Messaging->sendWhatsapp(['whatsapp_template_id' => 't1', 'variables' => []]);
        self::assertSame('{"whatsapp_template_id":"t1","variables":{}}', (string) $this->lastRequest()->getBody());
        $bunce->V1->Messaging->sendWhatsapp(['whatsapp_template_id' => 't1', 'variables' => ['code' => '1234']]);
        self::assertSame('{"whatsapp_template_id":"t1","variables":{"code":"1234"}}', (string) $this->lastRequest()->getBody());
    }

    public function testArrayMethodsRejectAResponseWithoutData(): void
    {
        $calls = [
            'createTemplate' => static fn (Bunce $bunce): array => $bunce->V1->Messaging->createTemplate(['subject' => 'Hi', 'message' => 'Hello', 'channel' => 'email']),
            'getTemplate' => static fn (Bunce $bunce): array => $bunce->V1->Messaging->getTemplate('template-1'),
            'get' => static fn (Bunce $bunce): array => $bunce->V1->Messaging->get('message-1'),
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
