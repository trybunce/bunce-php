<?php

declare(strict_types=1);

namespace trybunce\Bunce\Exceptions;

/**
 * Thrown when the API answers with 404: the route or the resource does not exist.
 */
class BunceNotFoundException extends BunceApiException
{
}
