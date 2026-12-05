<?php

declare(strict_types=1);

/** @var \trybunce\Bunce\Bunce $bunce */
$bunce = require __DIR__ . '/../bootstrap.php';

$result = $bunce->V1->Messaging->sendEmail(['sender_email' => 'sender@example.com', 'sender_name' => 'Sender', 'email' => 'user@example.com', 'message_type' => 'notification', 'subject' => 'Welcome', 'text' => 'Hello']);

print_r($result);
