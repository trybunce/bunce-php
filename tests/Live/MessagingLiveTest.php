<?php

declare(strict_types=1);

namespace trybunce\Bunce\Tests\Live;

use PHPUnit\Framework\Attributes\Group;
use trybunce\Bunce\SDK\BuncePaginatedResult;

#[Group('live')]
final class MessagingLiveTest extends LiveTestCase
{
    public function testListTemplatesReturnsAPage(): void
    {
        $page = $this->bunce->V1->Messaging->listTemplates();

        self::assertInstanceOf(BuncePaginatedResult::class, $page);
        self::assertSame($page->count(), count($page->data));
    }

    public function testGetTemplateReturnsTheFirstListedTemplate(): void
    {
        $id = $this->firstId($this->bunce->V1->Messaging->listTemplates(), 'id');

        $template = $this->bunce->V1->Messaging->getTemplate($id);

        self::assertArrayHasKey('id', $template);
    }

    public function testListReturnsAPage(): void
    {
        $page = $this->bunce->V1->Messaging->list();

        self::assertInstanceOf(BuncePaginatedResult::class, $page);
        self::assertSame($page->count(), count($page->data));
    }

    public function testGetReturnsTheFirstListedMessage(): void
    {
        $id = $this->firstId($this->bunce->V1->Messaging->list(), 'id');

        $message = $this->bunce->V1->Messaging->get($id);

        self::assertArrayHasKey('id', $message);
    }
}
