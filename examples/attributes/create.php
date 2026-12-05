<?php

declare(strict_types=1);

/** @var \Bunce\Bunce $bunce */
$bunce = require __DIR__ . '/../bootstrap.php';

$result = $bunce->Attributes->create(['name' => 'Birthday', 'data_type' => 'timestamp']);

print_r($result);
