<?php

declare(strict_types=1);

namespace trybunce\Bunce\SDK\Broadcasts;

abstract class BunceBroadcastChannels
{
    public const EMAIL = 'email';

    public const SMS = 'sms';

    public const WHATSAPP = 'whatsapp';

    public const PUSH_NOTIFICATION = 'push_notification';
}
