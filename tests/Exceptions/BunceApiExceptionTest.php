<?php

declare(strict_types=1);

namespace trybunce\Bunce\Tests\Exceptions;

use GuzzleHttp\Psr7\Response;
use trybunce\Bunce\Exceptions\BunceApiException;
use trybunce\Bunce\Exceptions\BunceException;
use trybunce\Bunce\Tests\TestCase;

final class BunceApiExceptionTest extends TestCase
{
    public function testIsABunceException(): void
    {
        self::assertInstanceOf(BunceException::class, new BunceApiException('Nope', 400));
    }

    public function testKeepsTheStatusCodeAndTheMessage(): void
    {
        $exception = new BunceApiException('Not allowed', 403);

        self::assertSame(403, $exception->getStatusCode());
        self::assertSame('Not allowed', $exception->getMessage());
    }

    public function testReadsTheMessageFromTheErrorBody(): void
    {
        $exception = BunceApiException::fromResponse(
            $this->jsonResponse(['success' => false, 'message' => 'The requested URL is invalid'], 404)
        );

        self::assertSame(404, $exception->getStatusCode());
        self::assertSame('The requested URL is invalid', $exception->getMessage());
        self::assertSame(404, $exception->getCode());
    }

    public function testBuildsTheSubclassItIsCalledOn(): void
    {
        $child = new class ('', 0) extends BunceApiException {
        };

        $exception = $child::fromResponse(new Response(409, [], '{"message":"Conflict"}'));

        self::assertInstanceOf($child::class, $exception);
    }

    public function testReadsValidationErrorsKeyedByField(): void
    {
        $exception = BunceApiException::fromResponse($this->jsonResponse([
            'success' => false,
            'message' => 'Validation failed',
            'errors' => ['email' => ['The email field is required.']],
        ], 422));

        self::assertSame(['email' => ['The email field is required.']], $exception->getErrors());
    }

    public function testReadsErrorsGivenAsAList(): void
    {
        $exception = BunceApiException::fromResponse($this->jsonResponse([
            'success' => false,
            'message' => 'Validation failed',
            'errors' => ['email is required', 'name is required'],
        ], 422));

        self::assertSame(['email is required', 'name is required'], $exception->getErrors());
    }

    public function testHasNoErrorsByDefault(): void
    {
        self::assertSame([], (new BunceApiException('Nope', 400))->getErrors());
        self::assertSame([], BunceApiException::fromResponse($this->jsonResponse(['message' => 'Nope'], 400))->getErrors());
    }

    public function testIgnoresErrorsThatAreNotAnArray(): void
    {
        $exception = BunceApiException::fromResponse($this->jsonResponse(['message' => 'Nope', 'errors' => 'bad'], 400));

        self::assertSame([], $exception->getErrors());
    }

    public function testKeepsTheDecodedAndTheRawBody(): void
    {
        $raw = '{"success":false,"message":"Validation failed","errors":{"email":["required"]}}';
        $exception = BunceApiException::fromResponse(new Response(422, ['Content-Type' => 'application/json'], $raw));

        self::assertSame(
            ['success' => false, 'message' => 'Validation failed', 'errors' => ['email' => ['required']]],
            $exception->getResponseBody()
        );
        self::assertSame($raw, $exception->getRawBody());
    }

    public function testHasNoBodyByDefault(): void
    {
        $exception = new BunceApiException('Nope', 500);

        self::assertNull($exception->getResponseBody());
        self::assertSame('', $exception->getRawBody());
    }

    public function testKeepsTheBodyThatIsNotAnObject(): void
    {
        $exception = BunceApiException::fromResponse(new Response(500, [], '"oops"'));

        self::assertNull($exception->getResponseBody());
        self::assertSame('"oops"', $exception->getRawBody());
    }

    public function testKeepsThePreviousException(): void
    {
        $previous = new \RuntimeException('cause');

        self::assertSame($previous, (new BunceApiException('Nope', 500, [], null, '', $previous))->getPrevious());
    }
}
