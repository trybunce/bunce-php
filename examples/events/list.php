<?php

declare(strict_types=1);

/** @var \trybunce\Bunce\Bunce $bunce */
$bunce = require __DIR__ . '/../bootstrap.php';

$page = $bunce->V1->Events->list(['per_page' => 20]);

foreach ($page as $event) {
    print_r($event);
}
