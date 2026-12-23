<?php

namespace Sunaoka\Aws\Structures\Connect\DescribeAnalyticsWidget;

trait DescribeAnalyticsWidgetTrait
{
    /**
     * @param DescribeAnalyticsWidgetRequest $args
     * @return DescribeAnalyticsWidgetResponse
     */
    public function describeAnalyticsWidget(DescribeAnalyticsWidgetRequest $args)
    {
        $result = parent::describeAnalyticsWidget($args->toArray());
        return new DescribeAnalyticsWidgetResponse($result->toArray());
    }
}
