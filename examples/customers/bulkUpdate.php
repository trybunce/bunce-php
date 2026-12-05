<?php

declare(strict_types=1);

/** @var \trybunce\Bunce\Bunce $bunce */
$bunce = require __DIR__ . '/../bootstrap.php';

$result = $bunce->V1->Customers->bulkUpdate([['customer_id' => '0000', 'first_name' => 'Ada']]);

print_r($result);
