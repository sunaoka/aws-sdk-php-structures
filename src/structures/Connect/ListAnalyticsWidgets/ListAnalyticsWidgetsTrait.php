<?php

namespace Sunaoka\Aws\Structures\Connect\ListAnalyticsWidgets;

trait ListAnalyticsWidgetsTrait
{
    /**
     * @param ListAnalyticsWidgetsRequest $args
     * @return ListAnalyticsWidgetsResponse
     */
    public function listAnalyticsWidgets(ListAnalyticsWidgetsRequest $args)
    {
        $result = parent::listAnalyticsWidgets($args->toArray());
        return new ListAnalyticsWidgetsResponse($result->toArray());
    }
}
