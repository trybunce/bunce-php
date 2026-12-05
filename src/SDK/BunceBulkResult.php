<?php

declare(strict_types=1);

namespace trybunce\Bunce\SDK;

class BunceBulkResult
{
    /**
     * @param  list<array<string, mixed>>  $saved
     * @param  array<int|string, string>  $errors
     */
    public function __construct(public readonly array $saved, public readonly array $errors)
    {
    }

    /** @param array<string, mixed> $envelope */
    public static function fromResponse(array $envelope): self
    {
        /** @var array{saved?: list<array<string, mixed>>, errors?: array<int|string, string>} $data */
        $data = $envelope['data'] ?? [];

        return new self($data['saved'] ?? [], $data['errors'] ?? []);
    }

    public function hasErrors(): bool
    {
        return $this->errors !== [];
    }
}
