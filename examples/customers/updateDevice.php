<?php

declare(strict_types=1);

/** @var \Bunce\Bunce $bunce */
$bunce = require __DIR__ . '/../bootstrap.php';

$result = $bunce->Customers->updateDevice('0000', ['current_device_token' => 'old-token', 'device_token' => 'new-token']);

print_r($result);
