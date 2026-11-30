<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetAppSubscriptionSummary;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $appId
 * @property 'STATUS'|'PLAN' $groupBy
 * @property int<0, max> $totalSubscribers
 * @property list<Shapes\SubscriptionGroup> $groups
 * @property \Aws\Api\DateTimeResult $updatedAt
 */
class GetAppSubscriptionSummaryResponse extends Response
{
}
