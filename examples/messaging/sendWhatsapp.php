<?php

declare(strict_types=1);

/** @var \trybunce\Bunce\Bunce $bunce */
$bunce = require __DIR__ . '/../bootstrap.php';

$result = $bunce->V1->Messaging->sendWhatsapp(['phone_no' => '+2348100000000', 'whatsapp_template_id' => 'template-id']);

print_r($result);
