<?php

namespace Sunaoka\Aws\Structures\SageMaker\GetLeaderboard;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string|null $Arn
 * @property string|null $Name
 * @property 'CUSTOMER_MODEL'|null $Type
 * @property string|null $Description
 * @property list<Shapes\LeaderboardRequiredMetric>|null $RequiredMetrics
 * @property list<Shapes\Tag>|null $Tags
 * @property \Aws\Api\DateTimeResult|null $CreationTime
 */
class GetLeaderboardResponse extends Response
{
}
