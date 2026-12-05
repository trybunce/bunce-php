<?php

declare(strict_types=1);

/** @var \trybunce\Bunce\Bunce $bunce */
$bunce = require __DIR__ . '/../bootstrap.php';

$result = $bunce->V1->Messaging->sendEmail(['email' => 'user@example.com', 'subject' => 'Welcome', 'text' => 'Hello']);

print_r($result);
