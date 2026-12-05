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
     * @param array<string, mixed>|null $responseBody
     */
    public function __construct(
        string $message,
        private readonly int $statusCode,
        private readonly array $errors = [],
        private readonly ?array $responseBody = null,
        private readonly string $rawBody = '',
        ?\Throwable $previous = null,
    ) {
        parent::__construct($message, $statusCode, $previous);
    }

    public static function fromResponse(ResponseInterface $response): static
    {
        $rawBody = (string) $response->getBody();
        $body = json_decode($rawBody, true);

        /** @var array<string, mixed>|null $responseBody */
        $responseBody = is_array($body) && ($body === [] || ! array_is_list($body)) ? $body : null;

        $message = is_string($responseBody['message'] ?? null) && $responseBody['message'] !== ''
            ? $responseBody['message']
            : sprintf('The Bunce API request failed with status %d.', $response->getStatusCode());
        $errors = is_array($responseBody['errors'] ?? null) ? $responseBody['errors'] : [];

        return new static($message, $response->getStatusCode(), $errors, $responseBody, $rawBody);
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

    /**
     * @return array<string, mixed>|null
     */
    public function getResponseBody(): ?array
    {
        return $this->responseBody;
    }

    public function getRawBody(): string
    {
        return $this->rawBody;
    }
}
