<?php

declare(strict_types=1);

/** @var \trybunce\Bunce\Bunce $bunce */
$bunce = require __DIR__ . '/../bootstrap.php';

$result = $bunce->V1->Messaging->createTemplate(['subject' => 'Verification', 'message' => 'Code: {{code}}', 'channel' => 'sms']);

print_r($result);
