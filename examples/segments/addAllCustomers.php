<?php

declare(strict_types=1);

/** @var \Bunce\Bunce $bunce */
$bunce = require __DIR__ . '/../bootstrap.php';

$added = $bunce->Segments->addAllCustomers('segment-id');

var_dump($added);
