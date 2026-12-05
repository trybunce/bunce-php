<?php

declare(strict_types=1);

namespace trybunce\Bunce\Exceptions;

use Psr\Http\Message\ResponseInterface;

/**
 * Thrown when the API answers with 429: too many requests.
 */
class BunceRateLimitException extends BunceApiException
{
    private ?int $retryAfter = null;

    public static function fromResponse(ResponseInterface $response): static
    {
        $exception = parent::fromResponse($response);
        $exception->retryAfter = self::parseRetryAfter($response->getHeaderLine('Retry-After'));

        return $exception;
    }

    /**
     * Seconds to wait before the next request, or null when the API did not say.
     */
    public function getRetryAfter(): ?int
    {
        return $this->retryAfter;
    }

    /**
     * Turns a Retry-After value (delay seconds or an HTTP date) into seconds from $now.
     *
     * @param int|null $now Unix time to count from; the current time when null
     */
    protected static function parseRetryAfter(string $value, ?int $now = null): ?int
    {
        $value = trim($value);

        if (preg_match('/^[0-9]+$/D', $value) === 1) {
            return (int) $value;
        }

        $date = self::parseHttpDate($value);

        return $date === null ? null : max(0, $date - ($now ?? time()));
    }

    /**
     * Reads the preferred HTTP date form and the obsolete RFC 850 form.
     */
    private static function parseHttpDate(string $value): ?int
    {
        foreach (['D, d M Y H:i:s \G\M\T', 'l, d-M-y H:i:s \G\M\T'] as $format) {
            $date = \DateTimeImmutable::createFromFormat('!' . $format, $value, new \DateTimeZone('UTC'));
            $errors = \DateTimeImmutable::getLastErrors();
            $isExact = $errors === false || ($errors['warning_count'] === 0 && $errors['error_count'] === 0);

            if ($date !== false && $isExact) {
                return $date->getTimestamp();
            }
        }

        return null;
    }
}
