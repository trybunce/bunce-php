<?php

declare(strict_types=1);

/** @var \trybunce\Bunce\Bunce $bunce */
$bunce = require __DIR__ . '/../bootstrap.php';

$result = $bunce->V1->Customers->bulkCreate([['customer_id' => '0000', 'first_name' => 'Ada', 'last_name' => 'Doe', 'phone_no' => '+2348100000000']]);

print_r($result);
