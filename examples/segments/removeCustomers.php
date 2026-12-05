<?php

declare(strict_types=1);

/** @var \trybunce\Bunce\Bunce $bunce */
$bunce = require __DIR__ . '/../bootstrap.php';

$removed = $bunce->V1->Segments->removeCustomers('segment-id', ['customer-1']);

var_dump($removed);
