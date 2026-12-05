<?php

declare(strict_types=1);

/** @var \trybunce\Bunce\Bunce $bunce */
$bunce = require __DIR__ . '/../bootstrap.php';

$sent = $bunce->V1->Broadcasts->sendEmail([
    'subject' => 'Our October newsletter',
    'message' => 'Hello from Bunce',
    'sender_email' => 'news@example.com',
    'sender_name' => 'Example News',
    'email' => 'news@example.com',
    'message_type' => 'broadcast',
    'schedule_type' => 'send-now',
    'recipients' => [
        'type' => 'customer',
        'customers' => [['customer_id' => 'CUS-1', 'email' => 'ada@example.com']],
    ],
]);

var_dump($sent);
