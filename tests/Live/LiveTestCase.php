<?php

declare(strict_types=1);

namespace trybunce\Bunce\Tests\Live;

use PHPUnit\Framework\TestCase;
use trybunce\Bunce\Bunce;

/**
 * Base class for the live smoke tests: read-only calls against the real Bunce API.
 *
 * The tests skip unless BUNCE_SECRET_KEY is set. BUNCE_BASE_URL is optional and overrides the default base URL.
 * Every concrete live test class must carry #[Group('live')], which keeps it out of `composer test`.
 */
abstract class LiveTestCase extends TestCase
{
    protected Bunce $bunce;

    protected function setUp(): void
    {
        $secretKey = getenv('BUNCE_SECRET_KEY');

        if (! is_string($secretKey) || trim($secretKey) === '') {
            self::markTestSkipped('BUNCE_SECRET_KEY is not set.');
        }

        $options = ['authentication' => ['secretKey' => $secretKey]];
        $baseUrl = getenv('BUNCE_BASE_URL');

        if (is_string($baseUrl) && trim($baseUrl) !== '') {
            $options['clientOptions'] = ['baseUrl' => $baseUrl];
        }

        $this->bunce = new Bunce($options);
    }

    /**
     * The string under $key in the first item, or a skipped test when there is no item to read.
     *
     * @param iterable<array-key, array<array-key, mixed>> $items
     */
    protected function firstId(iterable $items, string $key): string
    {
        foreach ($items as $item) {
            $id = $item[$key] ?? null;

            if (is_string($id) && $id !== '') {
                return $id;
            }

            self::fail(sprintf('The first item has no string "%s" key.', $key));
        }

        self::markTestSkipped('The account has nothing to read.');
    }
}
