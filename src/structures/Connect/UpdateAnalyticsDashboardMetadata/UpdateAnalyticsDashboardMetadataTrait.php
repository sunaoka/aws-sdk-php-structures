<?php

namespace Sunaoka\Aws\Structures\Connect\UpdateAnalyticsDashboardMetadata;

trait UpdateAnalyticsDashboardMetadataTrait
{
    /**
     * @param UpdateAnalyticsDashboardMetadataRequest $args
     * @return UpdateAnalyticsDashboardMetadataResponse
     */
    public function updateAnalyticsDashboardMetadata(UpdateAnalyticsDashboardMetadataRequest $args)
    {
        $result = parent::updateAnalyticsDashboardMetadata($args->toArray());
        return new UpdateAnalyticsDashboardMetadataResponse($result->toArray());
    }
}
