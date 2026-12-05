<?php

declare(strict_types=1);

namespace trybunce\Bunce\Tests;

use ArrayObject;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\Before;
use PHPUnit\Framework\TestCase as PHPUnitTestCase;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use ReflectionClass;
use Throwable;
use trybunce\Bunce\Bunce;

/**
 * Base class for unit tests: a Bunce client whose requests never leave the process.
 *
 * @phpstan-type HistoryEntry array{request: RequestInterface, response: ResponseInterface|null, error: mixed, options: array<array-key, mixed>}
 */
abstract class TestCase extends PHPUnitTestCase
{
    protected const SECRET_KEY = 'sk_test_secret';

    /**
     * Every request the mocked client sent, with the response and the Guzzle options.
     *
     * @var ArrayObject<int, HistoryEntry>
     */
    protected ArrayObject $history;

    #[Before]
    public function resetHistory(): void
    {
        $this->history = new ArrayObject();
    }

    /**
     * Builds a Bunce instance that answers with the given responses, in order.
     *
     * The client options stay loosely typed so a test can pass invalid values on purpose.
     *
     * @param list<ResponseInterface|Throwable> $responses
     * @param array<string, mixed> $clientOptions
     */
    protected function bunce(array $responses, array $clientOptions = []): Bunce
    {
        return (new ReflectionClass(Bunce::class))->newInstance([
            'authentication' => ['secretKey' => self::SECRET_KEY],
            'clientOptions' => array_merge($clientOptions, ['handler' => $this->handlerStack($responses)]),
        ]);
    }

    /**
     * @param array<string, mixed> $body
     */
    protected function jsonResponse(array $body, int $status = 200): ResponseInterface
    {
        return new Response($status, ['Content-Type' => 'application/json'], json_encode($body, JSON_THROW_ON_ERROR));
    }

    /**
     * @return list<RequestInterface>
     */
    protected function requests(): array
    {
        return array_values(array_map(
            static fn (array $entry): RequestInterface => $entry['request'],
            $this->history->getArrayCopy()
        ));
    }

    protected function lastRequest(): RequestInterface
    {
        $requests = $this->requests();

        if ($requests === []) {
            self::fail('The client has not sent a request.');
        }

        return $requests[array_key_last($requests)];
    }

    /**
     * A Guzzle handler stack that replays the responses and records every request in the history.
     *
     * @param list<ResponseInterface|Throwable> $responses
     * @return HandlerStack<mixed>
     */
    protected function handlerStack(array $responses): HandlerStack
    {
        $stack = HandlerStack::create(new MockHandler($responses));
        $stack->push(self::recordHistory($this->history));

        return $stack;
    }

    /**
     * The history container is an object, so it needs no by-reference argument here.
     *
     * @param ArrayObject<int, HistoryEntry> $history
     */
    private static function recordHistory(ArrayObject $history): callable
    {
        return Middleware::history($history);
    }
}
