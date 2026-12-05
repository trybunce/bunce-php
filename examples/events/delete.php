<?php

declare(strict_types=1);

/** @var \Bunce\Bunce $bunce */
$bunce = require __DIR__ . '/../bootstrap.php';

$deleted = $bunce->Events->delete('event-id');

var_dump($deleted);
