<?php

namespace Sunaoka\Aws\Structures\Acm\GetInventoryInsights;

use Sunaoka\Aws\Structures\Request;

/**
 * @property list<Shapes\InventoryAggregateRequest> $RequestedAggregates
 */
class GetInventoryInsightsRequest extends Request
{
    /**
     * @param array{RequestedAggregates: list<Shapes\InventoryAggregateRequest>} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
