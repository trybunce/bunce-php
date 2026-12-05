<?php

declare(strict_types=1);

namespace trybunce\Bunce\Tests\Exceptions;

use GuzzleHttp\Psr7\Response;
use trybunce\Bunce\Exceptions\BunceApiException;
use trybunce\Bunce\Exceptions\BunceException;
use trybunce\Bunce\Tests\TestCase;

final class BunceApiExceptionTest extends TestCase
{
    public function testIsABunceException(): void
    {
        self::assertInstanceOf(BunceException::class, new BunceApiException('Nope', 400));
    }

    public function testKeepsTheStatusCodeAndTheMessage(): void
    {
        $exception = new BunceApiException('Not allowed', 403);

        self::assertSame(403, $exception->getStatusCode());
        self::assertSame('Not allowed', $exception->getMessage());
    }

    public function testReadsTheMessageFromTheErrorBody(): void
    {
        $exception = BunceApiException::fromResponse(
            $this->jsonResponse(['success' => false, 'message' => 'The requested URL is invalid'], 404)
        );

        self::assertSame(404, $exception->getStatusCode());
        self::assertSame('The requested URL is invalid', $exception->getMessage());
        self::assertSame(404, $exception->getCode());
    }

    public function testBuildsTheSubclassItIsCalledOn(): void
    {
        $child = new class ('', 0) extends BunceApiException {
        };

        $exception = $child::fromResponse(new Response(409, [], '{"message":"Conflict"}'));

        self::assertInstanceOf($child::class, $exception);
    }
}
