<?php

declare(strict_types=1);

/** @var \trybunce\Bunce\Bunce $bunce */
$bunce = require __DIR__ . '/../bootstrap.php';

$result = $bunce->V1->Customers->updateDevice('0000', ['current_device_token' => 'old-token', 'device_token' => 'new-token']);

print_r($result);
