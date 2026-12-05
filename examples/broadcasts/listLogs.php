<?php

declare(strict_types=1);

/** @var \trybunce\Bunce\Bunce $bunce */
$bunce = require __DIR__ . '/../bootstrap.php';

$logs = $bunce->V1->Broadcasts->listLogs([
    'statuses' => ['sent', 'opened'],
    'customer_ids' => ['CUS-1'],
    'from' => '2026-11-01',
    'to' => '2026-11-30',
]);

print_r($logs->data);
