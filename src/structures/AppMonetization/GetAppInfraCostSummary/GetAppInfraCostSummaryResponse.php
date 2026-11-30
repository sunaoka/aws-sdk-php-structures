<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetAppInfraCostSummary;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $appId
 * @property 'ESTIMATE'|'ACTUAL' $costType
 * @property 'USD' $currency
 * @property 'SERVICE'|'USER'|'TIME' $groupBy
 * @property string $total
 * @property list<Shapes\CostGroup> $groups
 * @property \Aws\Api\DateTimeResult $startedAt
 * @property \Aws\Api\DateTimeResult $endedAt
 * @property \Aws\Api\DateTimeResult $updatedAt
 */
class GetAppInfraCostSummaryResponse extends Response
{
}
