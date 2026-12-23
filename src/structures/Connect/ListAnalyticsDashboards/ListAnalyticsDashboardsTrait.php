<?php

namespace Sunaoka\Aws\Structures\Connect\ListAnalyticsDashboards;

trait ListAnalyticsDashboardsTrait
{
    /**
     * @param ListAnalyticsDashboardsRequest $args
     * @return ListAnalyticsDashboardsResponse
     */
    public function listAnalyticsDashboards(ListAnalyticsDashboardsRequest $args)
    {
        $result = parent::listAnalyticsDashboards($args->toArray());
        return new ListAnalyticsDashboardsResponse($result->toArray());
    }
}
