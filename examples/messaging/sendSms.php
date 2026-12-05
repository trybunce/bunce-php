<?php

declare(strict_types=1);

/** @var \trybunce\Bunce\Bunce $bunce */
$bunce = require __DIR__ . '/../bootstrap.php';

$result = $bunce->V1->Messaging->sendSms(['sender_id' => 'Bunce', 'customer_id' => 'customer-id', 'phone_no' => '+2348100000000', 'subject' => 'Welcome', 'message' => 'Hello']);

print_r($result);
