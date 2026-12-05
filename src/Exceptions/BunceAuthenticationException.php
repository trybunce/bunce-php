<?php

declare(strict_types=1);

namespace trybunce\Bunce\Exceptions;

/**
 * Thrown when the API answers with 401: the secret key is missing or wrong.
 */
class BunceAuthenticationException extends BunceApiException
{
}
