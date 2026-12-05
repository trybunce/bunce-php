<?php

declare(strict_types=1);

/** @var \trybunce\Bunce\Bunce $bunce */
$bunce = require __DIR__ . '/../bootstrap.php';

$result = $bunce->V1->Messaging->sendPushNotification(['customer_id' => 'customer-id', 'title' => 'Hello', 'message' => 'Welcome', 'provider' => 'firebase']);

print_r($result);
