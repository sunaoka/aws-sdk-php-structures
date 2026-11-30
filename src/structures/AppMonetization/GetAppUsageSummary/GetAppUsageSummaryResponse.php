<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetAppUsageSummary;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $appId
 * @property 'METRIC'|'USER'|'TIME' $groupBy
 * @property int $totalEvents
 * @property list<Shapes\UsageGroup> $groups
 * @property \Aws\Api\DateTimeResult $startedAt
 * @property \Aws\Api\DateTimeResult $endedAt
 * @property \Aws\Api\DateTimeResult $updatedAt
 */
class GetAppUsageSummaryResponse extends Response
{
}
