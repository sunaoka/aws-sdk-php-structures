<?php

namespace Sunaoka\Aws\Structures\Connect\DescribeAnalyticsDashboard;

trait DescribeAnalyticsDashboardTrait
{
    /**
     * @param DescribeAnalyticsDashboardRequest $args
     * @return DescribeAnalyticsDashboardResponse
     */
    public function describeAnalyticsDashboard(DescribeAnalyticsDashboardRequest $args)
    {
        $result = parent::describeAnalyticsDashboard($args->toArray());
        return new DescribeAnalyticsDashboardResponse($result->toArray());
    }
}
