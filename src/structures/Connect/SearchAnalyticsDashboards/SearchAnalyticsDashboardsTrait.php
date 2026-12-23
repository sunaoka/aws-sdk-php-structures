<?php

namespace Sunaoka\Aws\Structures\Connect\SearchAnalyticsDashboards;

trait SearchAnalyticsDashboardsTrait
{
    /**
     * @param SearchAnalyticsDashboardsRequest $args
     * @return SearchAnalyticsDashboardsResponse
     */
    public function searchAnalyticsDashboards(SearchAnalyticsDashboardsRequest $args)
    {
        $result = parent::searchAnalyticsDashboards($args->toArray());
        return new SearchAnalyticsDashboardsResponse($result->toArray());
    }
}
