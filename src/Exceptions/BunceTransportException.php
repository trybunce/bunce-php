<?php

declare(strict_types=1);

namespace trybunce\Bunce\Exceptions;

/**
 * Thrown when no HTTP response arrived: a network failure, a timeout, or a refused connection.
 */
class BunceTransportException extends BunceException
{
}
