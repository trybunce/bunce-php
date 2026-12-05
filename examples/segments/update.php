<?php

declare(strict_types=1);

/** @var \Bunce\Bunce $bunce */
$bunce = require __DIR__ . '/../bootstrap.php';

$segment = $bunce->Segments->update('segment-id', ['name' => 'Loyal members']);

print_r($segment);
