<?php

namespace Sunaoka\Aws\Structures\Connect\UpdateAnalyticsDashboardContent;

trait UpdateAnalyticsDashboardContentTrait
{
    /**
     * @param UpdateAnalyticsDashboardContentRequest $args
     * @return UpdateAnalyticsDashboardContentResponse
     */
    public function updateAnalyticsDashboardContent(UpdateAnalyticsDashboardContentRequest $args)
    {
        $result = parent::updateAnalyticsDashboardContent($args->toArray());
        return new UpdateAnalyticsDashboardContentResponse($result->toArray());
    }
}
