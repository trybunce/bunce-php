<?php

declare(strict_types=1);

/** @var \trybunce\Bunce\Bunce $bunce */
$bunce = require __DIR__ . '/../bootstrap.php';

$broadcast = $bunce->V1->Broadcasts->get('9e73ddb2-1a6c-4165-8609-e225413f3226');

print_r($broadcast);
