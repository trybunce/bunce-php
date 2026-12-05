<?php

declare(strict_types=1);

/** @var \trybunce\Bunce\Bunce $bunce */
$bunce = require __DIR__ . '/../bootstrap.php';

$result = $bunce->V1->Customers->list(['per_page' => 20, 'customer_ids' => ['0000', '1111']]);

print_r($result);
