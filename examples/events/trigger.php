<?php

declare(strict_types=1);

/** @var \Bunce\Bunce $bunce */
$bunce = require __DIR__ . '/../bootstrap.php';

$triggered = $bunce->V1->Events->trigger('event-id', [
    'email' => 'customer@example.com',
    'amount' => 42,
]);

var_dump($triggered);
