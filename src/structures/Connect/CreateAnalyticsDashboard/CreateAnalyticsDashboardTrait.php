<?php

namespace Sunaoka\Aws\Structures\Connect\CreateAnalyticsDashboard;

trait CreateAnalyticsDashboardTrait
{
    /**
     * @param CreateAnalyticsDashboardRequest $args
     * @return CreateAnalyticsDashboardResponse
     */
    public function createAnalyticsDashboard(CreateAnalyticsDashboardRequest $args)
    {
        $result = parent::createAnalyticsDashboard($args->toArray());
        return new CreateAnalyticsDashboardResponse($result->toArray());
    }
}
