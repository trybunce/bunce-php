<?php

declare(strict_types=1);

/** @var \trybunce\Bunce\Bunce $bunce */
$bunce = require __DIR__ . '/../bootstrap.php';

$page = $bunce->V1->Broadcasts->list(['per_page' => 20]);

print_r($page->data);
