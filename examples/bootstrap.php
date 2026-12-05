<?php

declare(strict_types=1);

use trybunce\Bunce\Bunce;

require __DIR__ . '/../vendor/autoload.php';

return new Bunce(['authentication' => ['secretKey' => (string) getenv('BUNCE_SECRET_KEY')]]);
