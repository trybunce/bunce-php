<?php

declare(strict_types=1);

namespace trybunce\Bunce\SDK;

class BuncePaginatedResult
{
    /**
     * @param  list<array<string, mixed>>  $data
     * @param  array{has_next_page: bool, has_prev_page: bool, next_page_cursor: ?string, prev_page_cursor: ?string, per_page: ?int}  $meta
     */
    public function __construct(public readonly array $data, public readonly array $meta)
    {
    }

    /**
     * @param  array<string, mixed>  $envelope
     */
    public static function fromResponse(array $envelope): self
    {
        if (is_array($envelope['data']) && array_key_exists('data', $envelope['data'])) {
            $envelope = $envelope['data'];
        }

        /** @var list<array<string, mixed>> $data */
        $data = $envelope['data'];
        /** @var array{has_next_page: bool, has_prev_page: bool, next_page_cursor: ?string, prev_page_cursor: ?string, per_page: ?int} $meta */
        $meta = $envelope['meta'];

        return new self($data, $meta);
    }
}
