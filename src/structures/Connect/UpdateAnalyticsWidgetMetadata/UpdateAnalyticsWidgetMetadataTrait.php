<?php

namespace Sunaoka\Aws\Structures\Connect\UpdateAnalyticsWidgetMetadata;

trait UpdateAnalyticsWidgetMetadataTrait
{
    /**
     * @param UpdateAnalyticsWidgetMetadataRequest $args
     * @return UpdateAnalyticsWidgetMetadataResponse
     */
    public function updateAnalyticsWidgetMetadata(UpdateAnalyticsWidgetMetadataRequest $args)
    {
        $result = parent::updateAnalyticsWidgetMetadata($args->toArray());
        return new UpdateAnalyticsWidgetMetadataResponse($result->toArray());
    }
}
