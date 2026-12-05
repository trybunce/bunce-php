<?php

declare(strict_types=1);

/** @var \trybunce\Bunce\Bunce $bunce */
$bunce = require __DIR__ . '/../bootstrap.php';

$added = $bunce->V1->Segments->addCustomers('segment-id', [
    ['customer_id' => 'customer-1', 'email' => 'customer@example.com'],
]);

var_dump($added);
