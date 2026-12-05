<?php

declare(strict_types=1);

/** @var \trybunce\Bunce\Bunce $bunce */
$bunce = require __DIR__ . '/../bootstrap.php';

$sent = $bunce->V1->Broadcasts->sendPushNotification([
    'subject' => 'New feature',
    'message' => 'Open the app to try it',
    'schedule_type' => 'send-now',
    'recipients' => [
        'type' => 'customer',
        'customers' => [[
            'customer_id' => 'CUS-1',
            'devices' => [['device_type' => 'ios', 'device_token' => '111118766834283']],
        ]],
    ],
]);

var_dump($sent);
