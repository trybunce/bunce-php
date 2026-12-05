<?php

declare(strict_types=1);

/** @var \Bunce\Bunce $bunce */
$bunce = require __DIR__ . '/../bootstrap.php';

$segment = $bunce->Segments->get('segment-id');

print_r($segment);
