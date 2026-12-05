<?php

declare(strict_types=1);

namespace trybunce\Bunce\Exceptions;

use Psr\Http\Message\ResponseInterface;

/**
 * Thrown when the Bunce API answers with an error status.
 *
 * @phpstan-consistent-constructor
 */
class BunceApiException extends BunceException
{
    /**
     * @param array<int|string, mixed> $errors
     */
    public function __construct(
        string $message,
        private readonly int $statusCode,
        private readonly array $errors = [],
    ) {
        parent::__construct($message, $statusCode);
    }

    public static function fromResponse(ResponseInterface $response): static
    {
        $body = json_decode((string) $response->getBody(), true);
        $message = is_array($body) && is_string($body['message'] ?? null) ? $body['message'] : '';

        $errors = is_array($body) && is_array($body['errors'] ?? null) ? $body['errors'] : [];

        return new static($message, $response->getStatusCode(), $errors);
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    /**
     * @return array<int|string, mixed>
     */
    public function getErrors(): array
    {
        return $this->errors;
    }
}
