<?php

declare(strict_types=1);

/** @var \trybunce\Bunce\Bunce $bunce */
$bunce = require __DIR__ . '/../bootstrap.php';

$segment = $bunce->V1->Segments->update('segment-id', ['name' => 'Loyal members']);

print_r($segment);
