<?php

declare(strict_types=1);

use trybunce\Bunce\Exceptions\BunceApiException;
use trybunce\Bunce\Exceptions\BunceException;
use trybunce\Bunce\Exceptions\BunceRateLimitException;
use trybunce\Bunce\Exceptions\BunceTransportException;
use trybunce\Bunce\Exceptions\BunceValidationException;
use trybunce\Bunce\SDK\BunceClient;

// The bootstrap file loads the Composer autoloader.
require __DIR__ . '/bootstrap.php';

// The resource methods are covered by their own examples, so this one calls the shared client directly.
$client = new BunceClient(['authentication' => ['secretKey' => (string) getenv('BUNCE_SECRET_KEY')]]);

try {
    $response = $client->get('/customers', ['per_page' => 1]);

    echo 'Request succeeded: ' . ($response['message'] ?? 'ok') . PHP_EOL;
} catch (BunceValidationException $e) {
    echo 'Validation failed: ' . $e->getMessage() . PHP_EOL;

    foreach ($e->getErrors() as $field => $messages) {
        echo '- ' . $field . PHP_EOL;
    }
} catch (BunceRateLimitException $e) {
    echo 'Rate limited, retry after ' . ($e->getRetryAfter() ?? 'an unknown number of') . ' seconds.' . PHP_EOL;
} catch (BunceApiException $e) {
    echo 'API error ' . $e->getStatusCode() . ': ' . $e->getMessage() . PHP_EOL;
} catch (BunceTransportException $e) {
    echo 'No response from the API: ' . $e->getMessage() . PHP_EOL;
} catch (BunceException $e) {
    echo 'SDK error: ' . $e->getMessage() . PHP_EOL;
}
