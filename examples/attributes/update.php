<?php

declare(strict_types=1);

/** @var \Bunce\Bunce $bunce */
$bunce = require __DIR__ . '/../bootstrap.php';

$result = $bunce->V1->Attributes->update('attribute-id', ['name' => 'Birth date']);

print_r($result);
