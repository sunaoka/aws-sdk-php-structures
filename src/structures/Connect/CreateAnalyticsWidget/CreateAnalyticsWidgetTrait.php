<?php

namespace Sunaoka\Aws\Structures\Connect\CreateAnalyticsWidget;

trait CreateAnalyticsWidgetTrait
{
    /**
     * @param CreateAnalyticsWidgetRequest $args
     * @return CreateAnalyticsWidgetResponse
     */
    public function createAnalyticsWidget(CreateAnalyticsWidgetRequest $args)
    {
        $result = parent::createAnalyticsWidget($args->toArray());
        return new CreateAnalyticsWidgetResponse($result->toArray());
    }
}
