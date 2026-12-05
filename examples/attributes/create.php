<?php

declare(strict_types=1);

/** @var \trybunce\Bunce\Bunce $bunce */
$bunce = require __DIR__ . '/../bootstrap.php';

$result = $bunce->V1->Attributes->create(['name' => 'Birthday', 'data_type' => 'timestamp']);

print_r($result);
