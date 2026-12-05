<?php

declare(strict_types=1);

/** @var \trybunce\Bunce\Bunce $bunce */
$bunce = require __DIR__ . '/../bootstrap.php';

$sent = $bunce->V1->Broadcasts->sendWhatsapp([
    'subject' => 'Order update',
    'message' => 'Your order has shipped',
    'whatsapp_template_id' => '77384334',
    'schedule_type' => 'send-now',
    'recipients' => ['type' => 'segment', 'segments' => ['seg-1']],
]);

var_dump($sent);
