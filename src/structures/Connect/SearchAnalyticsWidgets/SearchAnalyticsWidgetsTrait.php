<?php

namespace Sunaoka\Aws\Structures\Connect\SearchAnalyticsWidgets;

trait SearchAnalyticsWidgetsTrait
{
    /**
     * @param SearchAnalyticsWidgetsRequest $args
     * @return SearchAnalyticsWidgetsResponse
     */
    public function searchAnalyticsWidgets(SearchAnalyticsWidgetsRequest $args)
    {
        $result = parent::searchAnalyticsWidgets($args->toArray());
        return new SearchAnalyticsWidgetsResponse($result->toArray());
    }
}
