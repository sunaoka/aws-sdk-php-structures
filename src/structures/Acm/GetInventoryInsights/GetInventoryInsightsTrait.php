<?php

namespace Sunaoka\Aws\Structures\Acm\GetInventoryInsights;

trait GetInventoryInsightsTrait
{
    /**
     * @param GetInventoryInsightsRequest $args
     * @return GetInventoryInsightsResponse
     */
    public function getInventoryInsights(GetInventoryInsightsRequest $args)
    {
        $result = parent::getInventoryInsights($args->toArray());
        return new GetInventoryInsightsResponse($result->toArray());
    }
}
