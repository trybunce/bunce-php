<?php

declare(strict_types=1);

/** @var \trybunce\Bunce\Bunce $bunce */
$bunce = require __DIR__ . '/../bootstrap.php';

$result = $bunce->V1->Attributes->setCustomerValues([['id' => 'attribute-id', 'customer_id' => 'customer-id', 'value' => '1990-01-01T00:00:00Z']]);

print_r($result);
