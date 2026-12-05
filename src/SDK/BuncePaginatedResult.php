<?php

declare(strict_types=1);

namespace trybunce\Bunce\SDK;

use trybunce\Bunce\Exceptions\BunceException;

/**
 * @implements \IteratorAggregate<int, array<string, mixed>>
 *
 * @phpstan-type CursorMeta array{has_next_page: bool, has_prev_page: bool, next_page_cursor: ?string, prev_page_cursor: ?string, per_page: ?int}
 */
class BuncePaginatedResult implements \Countable, \IteratorAggregate
{
    /**
     * @param  list<array<string, mixed>>  $data
     * @param  CursorMeta  $meta
     */
    public function __construct(public readonly array $data, public readonly array $meta)
    {
    }

    /**
     * A missing or null `data` gives an empty page; any other value that is not a list throws.
     *
     * @param  array<string, mixed>  $envelope
     *
     * @throws BunceException
     */
    public static function fromResponse(array $envelope): self
    {
        if (is_array($envelope['data'] ?? null) && (array_key_exists('data', $envelope['data']) || array_key_exists('meta', $envelope['data']))) {
            $envelope = $envelope['data'];
        }

        $data = $envelope['data'] ?? [];

        if (! is_array($data) || ! array_is_list($data)) {
            throw new BunceException('The Bunce API returned page data that is not a list.');
        }

        $rawMeta = is_array($envelope['meta'] ?? null) ? $envelope['meta'] : [];
        $meta = [
            'has_next_page' => is_bool($rawMeta['has_next_page'] ?? null) ? $rawMeta['has_next_page'] : false,
            'has_prev_page' => is_bool($rawMeta['has_prev_page'] ?? null) ? $rawMeta['has_prev_page'] : false,
            'next_page_cursor' => is_string($rawMeta['next_page_cursor'] ?? null) ? $rawMeta['next_page_cursor'] : null,
            'prev_page_cursor' => is_string($rawMeta['prev_page_cursor'] ?? null) ? $rawMeta['prev_page_cursor'] : null,
            'per_page' => is_int($rawMeta['per_page'] ?? null) ? $rawMeta['per_page'] : null,
        ];

        /** @var list<array<string, mixed>> $data */
        return new self($data, $meta);
    }

    public function hasNextPage(): bool
    {
        return $this->meta['has_next_page'];
    }

    public function hasPrevPage(): bool
    {
        return $this->meta['has_prev_page'];
    }

    public function nextCursor(): ?string
    {
        return $this->meta['next_page_cursor'];
    }

    public function prevCursor(): ?string
    {
        return $this->meta['prev_page_cursor'];
    }

    public function perPage(): ?int
    {
        return $this->meta['per_page'];
    }

    public function count(): int
    {
        return count($this->data);
    }

    /** @return \ArrayIterator<int, array<string, mixed>> */
    public function getIterator(): \ArrayIterator
    {
        return new \ArrayIterator($this->data);
    }
}
