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

}
