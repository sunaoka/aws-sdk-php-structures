<?php

namespace Sunaoka\Aws\Structures\Connect\UpdateAnalyticsWidgetContent;

trait UpdateAnalyticsWidgetContentTrait
{
    /**
     * @param UpdateAnalyticsWidgetContentRequest $args
     * @return UpdateAnalyticsWidgetContentResponse
     */
    public function updateAnalyticsWidgetContent(UpdateAnalyticsWidgetContentRequest $args)
    {
        $result = parent::updateAnalyticsWidgetContent($args->toArray());
        return new UpdateAnalyticsWidgetContentResponse($result->toArray());
    }
}
