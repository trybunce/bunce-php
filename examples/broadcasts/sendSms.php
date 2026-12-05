<?php

declare(strict_types=1);

/** @var \trybunce\Bunce\Bunce $bunce */
$bunce = require __DIR__ . '/../bootstrap.php';

$sent = $bunce->V1->Broadcasts->sendSms([
    'subject' => 'Flash sale',
    'message' => 'Everything is 20% off today',
    'track_links' => true,
    'include_unsubscribe_link' => true,
    'schedule_type' => 'send-now',
    'all_customers' => true,
]);

var_dump($sent);
