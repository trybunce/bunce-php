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

    private static function parseRetryAfter(string $value): ?int
    {
        if (preg_match('/^[0-9]+$/D', trim($value)) === 1) {
            return (int) $value;
        }

        return null;
    }
}
