<?php

declare(strict_types=1);

/** @var \Bunce\Bunce $bunce */
$bunce = require __DIR__ . '/../bootstrap.php';

$removed = $bunce->Segments->removeCustomers('segment-id', ['customer-1']);

var_dump($removed);
