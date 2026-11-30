<?php

namespace Sunaoka\Aws\Structures\Acm\GetInventoryInsights;

use Sunaoka\Aws\Structures\Response;

/**
 * @property int $CertificateCount
 * @property \Aws\Api\DateTimeResult|null $UpdatedAt
 * @property list<Shapes\InventoryAggregateResult> $Aggregates
 */
class GetInventoryInsightsResponse extends Response
{
}
