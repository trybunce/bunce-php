<?php

declare(strict_types=1);

namespace trybunce\Bunce\Tests\SDK;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use trybunce\Bunce\Exceptions\BunceException;
use trybunce\Bunce\SDK\BuncePaginatedResult;

final class BuncePaginatedResultTest extends TestCase
{
    public function testReadsTopLevelDataAndMeta(): void
    {
        $data = [['id' => 'one'], ['id' => 'two']];
        $meta = [
            'has_next_page' => true,
            'has_prev_page' => false,
            'next_page_cursor' => 'next',
            'prev_page_cursor' => null,
            'per_page' => 20,
        ];

        $result = BuncePaginatedResult::fromResponse(['data' => $data, 'meta' => $meta]);

        self::assertSame($data, $result->data);
        self::assertSame($meta, $result->meta);
    }

    public function testReadsNestedCustomerPage(): void
    {
        $data = [['id' => 'customer']];
        $meta = [
            'has_next_page' => false,
            'has_prev_page' => true,
            'next_page_cursor' => null,
            'prev_page_cursor' => 'previous',
            'per_page' => 10,
        ];

        $result = BuncePaginatedResult::fromResponse(['data' => ['data' => $data, 'meta' => $meta]]);

        self::assertSame($data, $result->data);
        self::assertSame($meta, $result->meta);
    }

    public function testDefaultsMissingPageMetadata(): void
    {
        $result = BuncePaginatedResult::fromResponse(['data' => []]);

        self::assertSame([
            'has_next_page' => false,
            'has_prev_page' => false,
            'next_page_cursor' => null,
            'prev_page_cursor' => null,
            'per_page' => null,
        ], $result->meta);
    }

    public function testDefaultsMissingDataToAnEmptyPage(): void
    {
        $result = BuncePaginatedResult::fromResponse([]);

        self::assertSame([], $result->data);
    }

    public function testReportsPageAvailability(): void
    {
        $result = BuncePaginatedResult::fromResponse([
            'data' => [],
            'meta' => ['has_next_page' => true, 'has_prev_page' => false],
        ]);

        self::assertTrue($result->hasNextPage());
        self::assertFalse($result->hasPrevPage());
    }

    public function testExposesPageCursorsAndSize(): void
    {
        $result = BuncePaginatedResult::fromResponse([
            'data' => [],
            'meta' => ['next_page_cursor' => 'next', 'prev_page_cursor' => 'prev', 'per_page' => 25],
        ]);

        self::assertSame('next', $result->nextCursor());
        self::assertSame('prev', $result->prevCursor());
        self::assertSame(25, $result->perPage());
    }

    public function testCountsPageItems(): void
    {
        $result = BuncePaginatedResult::fromResponse(['data' => [['id' => 'a'], ['id' => 'b']]]);

        self::assertCount(2, $result);
    }

    public function testIteratesPageItemsInOrder(): void
    {
        $data = [['id' => 'a'], ['id' => 'b']];
        $result = BuncePaginatedResult::fromResponse(['data' => $data]);

        self::assertSame($data, iterator_to_array($result));
    }

    public function testReadsNestedMetaWhenThePageDataIsMissing(): void
    {
        $result = BuncePaginatedResult::fromResponse([
            'data' => ['meta' => ['has_next_page' => true, 'next_page_cursor' => 'next']],
        ]);

        self::assertSame([], $result->data);
        self::assertTrue($result->hasNextPage());
        self::assertSame('next', $result->nextCursor());
    }

    /**
     * @return array<string, array{array<string, mixed>}>
     */
    public static function dataThatIsNotAListProvider(): array
    {
        return [
            'object' => [['data' => ['id' => 'a']]],
            'string' => [['data' => 'oops']],
            'integer' => [['data' => 1]],
            'true' => [['data' => true]],
            'nested object' => [['data' => ['data' => ['id' => 'a'], 'meta' => []]]],
            'nested string' => [['data' => ['data' => 'oops']]],
            'list with gaps' => [['data' => [1 => ['id' => 'a']]]],
        ];
    }

    /**
     * @param array<string, mixed> $envelope
     */
    #[DataProvider('dataThatIsNotAListProvider')]
    public function testRejectsDataThatIsNotAList(array $envelope): void
    {
        $this->expectException(BunceException::class);
        $this->expectExceptionMessage('The Bunce API returned page data that is not a list.');

        BuncePaginatedResult::fromResponse($envelope);
    }

    public function testDefaultsNullDataToAnEmptyPage(): void
    {
        self::assertSame([], BuncePaginatedResult::fromResponse(['success' => true, 'data' => null])->data);
        self::assertSame([], BuncePaginatedResult::fromResponse(['data' => ['data' => null, 'meta' => []]])->data);
    }
}
