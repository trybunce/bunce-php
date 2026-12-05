<?php

declare(strict_types=1);

namespace Bunce\SDK\Messaging;

abstract class BunceMessageChannels
{
    public const EMAIL = 'email';

    public const SMS = 'sms';

    public const PUSH_NOTIFICATION = 'push-notification';

    public const WHATSAPP = 'whatsapp';
}
