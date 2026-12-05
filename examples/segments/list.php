<?php

declare(strict_types=1);

/** @var \trybunce\Bunce\Bunce $bunce */
$bunce = require __DIR__ . '/../bootstrap.php';

$segments = $bunce->V1->Segments->list(['page' => 1, 'per_page' => 20]);

print_r($segments);
