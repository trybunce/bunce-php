<?php

declare(strict_types=1);

/** @var \trybunce\Bunce\Bunce $bunce */
$bunce = require __DIR__ . '/../bootstrap.php';

$added = $bunce->V1->Segments->addAllCustomers('segment-id');

var_dump($added);
