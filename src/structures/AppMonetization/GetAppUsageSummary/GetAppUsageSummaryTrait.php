<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetAppUsageSummary;

trait GetAppUsageSummaryTrait
{
    /**
     * @param GetAppUsageSummaryRequest $args
     * @return GetAppUsageSummaryResponse
     */
    public function getAppUsageSummary(GetAppUsageSummaryRequest $args)
    {
        $result = parent::getAppUsageSummary($args->toArray());
        return new GetAppUsageSummaryResponse($result->toArray());
    }
}
