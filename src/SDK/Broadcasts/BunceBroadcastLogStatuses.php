<?php

declare(strict_types=1);

namespace trybunce\Bunce\SDK\Broadcasts;

abstract class BunceBroadcastLogStatuses
{
    public const SENT = 'sent';

    public const DELIVERED = 'delivered';

    public const OPENED = 'opened';

    public const CLICKED = 'clicked';

    public const BOUNCED = 'bounced';

    public const FAILED = 'failed';

    public const COMPLAINED = 'complained';

    public const UNSUBSCRIBED = 'unsubscribed';
}
