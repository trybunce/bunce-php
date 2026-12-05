<?php

declare(strict_types=1);

namespace trybunce\Bunce\Tests\SDK;

use PHPUnit\Framework\TestCase;
use trybunce\Bunce\SDK\BunceBulkResult;

final class BunceBulkResultTest extends TestCase
{
    public function testReadsSavedRowsAndErrors(): void
    {
        $saved = [['customer_id' => 'first']];
        $errors = [1 => 'Invalid value'];

        $result = BunceBulkResult::fromResponse(['data' => ['saved' => $saved, 'errors' => $errors]]);

        self::assertSame($saved, $result->saved);
        self::assertSame($errors, $result->errors);
    }

    public function testDefaultsMissingRowsAndErrors(): void
    {
        foreach ([[], ['data' => []], ['data' => null]] as $envelope) {
            $result = BunceBulkResult::fromResponse($envelope);
            self::assertSame([], $result->saved);
            self::assertSame([], $result->errors);
        }
    }

    public function testPreservesErrorIndexesFromJson(): void
    {
        /** @var array<string, mixed> $envelope */
        $envelope = json_decode('{"data":{"saved":[],"errors":{"1":"invalid","4":"missing"}}}', true, 512, JSON_THROW_ON_ERROR);
        $result = BunceBulkResult::fromResponse($envelope);

        self::assertSame([1 => 'invalid', 4 => 'missing'], $result->errors);
    }

    public function testReportsWhetherBulkErrorsExist(): void
    {
        self::assertFalse(BunceBulkResult::fromResponse([])->hasErrors());
        self::assertTrue(BunceBulkResult::fromResponse(['data' => ['errors' => [1 => 'invalid']]])->hasErrors());
    }
}
