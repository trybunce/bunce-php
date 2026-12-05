<?php

declare(strict_types=1);

use trybunce\Bunce\Exceptions\BunceApiException;
use trybunce\Bunce\Exceptions\BunceConfigurationException;
use trybunce\Bunce\Exceptions\BunceException;
use trybunce\Bunce\Exceptions\BunceRateLimitException;
use trybunce\Bunce\Exceptions\BunceTransportException;
use trybunce\Bunce\Exceptions\BunceValidationException;

try {
    // The bootstrap throws a BunceConfigurationException when BUNCE_SECRET_KEY is not set.
    /** @var \trybunce\Bunce\Bunce $bunce */
    $bunce = require __DIR__ . '/bootstrap.php';

    $customer = $bunce->V1->Customers->get('0000');

    echo 'Found the customer.' . PHP_EOL;
} catch (BunceValidationException $e) {
    echo 'Validation failed: ' . $e->getMessage() . PHP_EOL;

    // The API sends errors as a map keyed by field, or as a list of messages.
    foreach ($e->getErrors() as $key => $error) {
        echo '- ' . (is_string($key) ? $key : (is_string($error) ? $error : '')) . PHP_EOL;
    }
} catch (BunceRateLimitException $e) {
    echo 'Rate limited, retry after ' . ($e->getRetryAfter() ?? 'an unknown number of') . ' seconds.' . PHP_EOL;
} catch (BunceApiException $e) {
    echo 'API error ' . $e->getStatusCode() . ': ' . $e->getMessage() . PHP_EOL;
} catch (BunceConfigurationException $e) {
    echo 'Configuration error: ' . $e->getMessage() . PHP_EOL;
} catch (BunceTransportException $e) {
    echo 'No response from the API: ' . $e->getMessage() . PHP_EOL;
} catch (BunceException $e) {
    echo 'SDK error: ' . $e->getMessage() . PHP_EOL;
}
