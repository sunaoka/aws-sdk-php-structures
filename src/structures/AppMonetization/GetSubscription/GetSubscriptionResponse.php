<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetSubscription;

use Sunaoka\Aws\Structures\Response;

/**
 * @property Shapes\Subscription $subscription
 * @property Shapes\PendingChange|null $pendingChange
 * @property \Aws\Api\DateTimeResult|null $currentPeriodEndsAt
 */
class GetSubscriptionResponse extends Response
{
}
