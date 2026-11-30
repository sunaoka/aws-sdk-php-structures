<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetMetric;

trait GetMetricTrait
{
    /**
     * @param GetMetricRequest $args
     * @return GetMetricResponse
     */
    public function getMetric(GetMetricRequest $args)
    {
        $result = parent::getMetric($args->toArray());
        return new GetMetricResponse($result->toArray());
    }
}
