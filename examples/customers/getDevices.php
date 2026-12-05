<?php

declare(strict_types=1);

/** @var \Bunce\Bunce $bunce */
$bunce = require __DIR__ . '/../bootstrap.php';

$result = $bunce->Customers->getDevices('0000');

print_r($result);
