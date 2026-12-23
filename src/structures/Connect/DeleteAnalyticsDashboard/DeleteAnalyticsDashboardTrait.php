<?php

namespace Sunaoka\Aws\Structures\Connect\DeleteAnalyticsDashboard;

trait DeleteAnalyticsDashboardTrait
{
    /**
     * @param DeleteAnalyticsDashboardRequest $args
     * @return DeleteAnalyticsDashboardResponse
     */
    public function deleteAnalyticsDashboard(DeleteAnalyticsDashboardRequest $args)
    {
        $result = parent::deleteAnalyticsDashboard($args->toArray());
        return new DeleteAnalyticsDashboardResponse($result->toArray());
    }
}
