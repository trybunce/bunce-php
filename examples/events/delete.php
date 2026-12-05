<?php

declare(strict_types=1);

/** @var \Bunce\Bunce $bunce */
$bunce = require __DIR__ . '/../bootstrap.php';

$deleted = $bunce->V1->Events->delete('event-id');

var_dump($deleted);
