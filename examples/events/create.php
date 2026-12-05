<?php

declare(strict_types=1);

/** @var \trybunce\Bunce\Bunce $bunce */
$bunce = require __DIR__ . '/../bootstrap.php';

$event = $bunce->V1->Events->create([
    'name' => 'Purchase',
    'description' => 'A completed purchase',
    'parameters' => [['name' => 'amount', 'type' => 'numeric', 'required' => true]],
]);

print_r($event);
