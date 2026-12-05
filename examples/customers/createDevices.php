<?php

declare(strict_types=1);

/** @var \trybunce\Bunce\Bunce $bunce */
$bunce = require __DIR__ . '/../bootstrap.php';

$result = $bunce->V1->Customers->createDevices('0000', [['device_type' => 'ios', 'device_token' => 'device-token']]);

print_r($result);
