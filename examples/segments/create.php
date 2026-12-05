<?php

declare(strict_types=1);

/** @var \trybunce\Bunce\Bunce $bunce */
$bunce = require __DIR__ . '/../bootstrap.php';

$segment = $bunce->V1->Segments->create([
    'name' => 'Loyal customers',
    'description' => 'Customers in the loyalty program',
]);

print_r($segment);
