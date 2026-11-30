<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetAppRevenueSummary;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $appId
 * @property string $period
 * @property 'USD' $currency
 * @property 'PLAN' $groupBy
 * @property string $totalRevenue
 * @property string $subscriptionRevenue
 * @property string $usageRevenue
 * @property list<Shapes\RevenueGroup> $groups
 * @property \Aws\Api\DateTimeResult $updatedAt
 */
class GetAppRevenueSummaryResponse extends Response
{
}
