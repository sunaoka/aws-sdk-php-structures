<?php

namespace Sunaoka\Aws\Structures\AppMonetization\UpdateMetric;

trait UpdateMetricTrait
{
    /**
     * @param UpdateMetricRequest $args
     * @return UpdateMetricResponse
     */
    public function updateMetric(UpdateMetricRequest $args)
    {
        $result = parent::updateMetric($args->toArray());
        return new UpdateMetricResponse($result->toArray());
    }
}
