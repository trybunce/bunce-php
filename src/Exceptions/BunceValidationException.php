<?php

declare(strict_types=1);

namespace trybunce\Bunce\Exceptions;

/**
 * Thrown when the API answers with 422: the payload failed validation (see getErrors()).
 */
class BunceValidationException extends BunceApiException
{
}
