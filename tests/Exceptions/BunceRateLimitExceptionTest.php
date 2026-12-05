<?php

declare(strict_types=1);

namespace trybunce\Bunce\Tests\Exceptions;

use GuzzleHttp\Psr7\Response;
use trybunce\Bunce\Exceptions\BunceApiException;
use trybunce\Bunce\Exceptions\BunceRateLimitException;
use trybunce\Bunce\Tests\TestCase;

final class BunceRateLimitExceptionTest extends TestCase
{
    public function testIsAnApiException(): void
    {
        self::assertInstanceOf(BunceApiException::class, new BunceRateLimitException('Slow down', 429));
    }

    public function testReadsTheRetryAfterSeconds(): void
    {
        $exception = BunceRateLimitException::fromResponse($this->rateLimited(['Retry-After' => '30']));

        self::assertSame(30, $exception->getRetryAfter());
        self::assertSame(429, $exception->getStatusCode());
        self::assertSame('Too many requests', $exception->getMessage());
    }

    public function testReadsZeroSeconds(): void
    {
        self::assertSame(0, BunceRateLimitException::fromResponse($this->rateLimited(['Retry-After' => '0']))->getRetryAfter());
    }

    public function testHasNoRetryAfterWhenBuiltByHand(): void
    {
        self::assertNull((new BunceRateLimitException('Slow down', 429))->getRetryAfter());
    }

    /**
     * @param array<string, string> $headers
     */
    private function rateLimited(array $headers): Response
    {
        return new Response(
            429,
            ['Content-Type' => 'application/json', ...$headers],
            '{"success":false,"message":"Too many requests"}'
        );
    }
}
