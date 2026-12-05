<?php

declare(strict_types=1);

namespace trybunce\Bunce\Tests\Exceptions;

use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\DataProvider;
use trybunce\Bunce\Exceptions\BunceApiException;
use trybunce\Bunce\Exceptions\BunceRateLimitException;
use trybunce\Bunce\Tests\TestCase;

final class BunceRateLimitExceptionTest extends TestCase
{
    /** 2026-12-05 10:00:00 UTC */
    private const NOW = 1796464800;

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

    public function testReadsAnHttpDateRetryAfterAsSecondsFromNow(): void
    {
        $date = gmdate(DATE_RFC7231, time() + 120);

        $retryAfter = BunceRateLimitException::fromResponse($this->rateLimited(['Retry-After' => $date]))->getRetryAfter();

        self::assertNotNull($retryAfter);
        self::assertGreaterThanOrEqual(118, $retryAfter);
        self::assertLessThanOrEqual(120, $retryAfter);
    }

    public function testCountsAnHttpDateFromAGivenClock(): void
    {
        self::assertSame(90, self::parse('Sat, 05 Dec 2026 10:01:30 GMT', self::NOW));
        self::assertSame(0, self::parse('Sat, 05 Dec 2026 10:00:00 GMT', self::NOW));
    }

    public function testNeverReturnsNegativeSecondsForAnHttpDateInThePast(): void
    {
        self::assertSame(0, self::parse('Fri, 04 Dec 2026 10:00:00 GMT', self::NOW));
        self::assertSame(0, BunceRateLimitException::fromResponse(
            $this->rateLimited(['Retry-After' => 'Wed, 21 Oct 2015 07:28:00 GMT'])
        )->getRetryAfter());
    }

    public function testReadsTheObsoleteRfc850DateForm(): void
    {
        self::assertSame(60, self::parse('Saturday, 05-Dec-26 10:01:00 GMT', self::NOW));
    }

    /**
     * @return array<string, array{string}>
     */
    public static function invalidRetryAfterProvider(): array
    {
        return [
            'empty' => [''],
            'words' => ['soon'],
            'relative date words' => ['tomorrow'],
            'negative seconds' => ['-5'],
            'decimal seconds' => ['1.5'],
            'seconds with a unit' => ['30s'],
            'date without a time zone' => ['Sat, 05 Dec 2026 10:01:30'],
            'date that does not exist' => ['Sat, 31 Feb 2026 10:01:30 GMT'],
        ];
    }

    #[DataProvider('invalidRetryAfterProvider')]
    public function testReturnsNullForAnInvalidRetryAfter(string $value): void
    {
        $exception = BunceRateLimitException::fromResponse($this->rateLimited(['Retry-After' => $value]));

        self::assertNull($exception->getRetryAfter());
        self::assertSame(429, $exception->getStatusCode());
    }

    public function testReturnsNullForAMissingRetryAfter(): void
    {
        $exception = BunceRateLimitException::fromResponse($this->rateLimited([]));

        self::assertNull($exception->getRetryAfter());
        self::assertSame('Too many requests', $exception->getMessage());
    }

    private static function parse(string $value, int $now): ?int
    {
        $probe = new class ('', 429) extends BunceRateLimitException {
            public static function parseAt(string $value, int $now): ?int
            {
                return self::parseRetryAfter($value, $now);
            }
        };

        return $probe::parseAt($value, $now);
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
