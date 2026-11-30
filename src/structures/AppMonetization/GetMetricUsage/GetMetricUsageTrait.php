<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetMetricUsage;

trait GetMetricUsageTrait
{
    /**
     * @param GetMetricUsageRequest $args
     * @return GetMetricUsageResponse
     */
    public function getMetricUsage(GetMetricUsageRequest $args)
    {
        $result = parent::getMetricUsage($args->toArray());
        return new GetMetricUsageResponse($result->toArray());
    }
}
