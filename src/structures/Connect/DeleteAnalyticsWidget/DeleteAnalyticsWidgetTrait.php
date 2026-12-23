<?php

namespace Sunaoka\Aws\Structures\Connect\DeleteAnalyticsWidget;

trait DeleteAnalyticsWidgetTrait
{
    /**
     * @param DeleteAnalyticsWidgetRequest $args
     * @return DeleteAnalyticsWidgetResponse
     */
    public function deleteAnalyticsWidget(DeleteAnalyticsWidgetRequest $args)
    {
        $result = parent::deleteAnalyticsWidget($args->toArray());
        return new DeleteAnalyticsWidgetResponse($result->toArray());
    }
}
