<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetAppRevenueSummary;

trait GetAppRevenueSummaryTrait
{
    /**
     * @param GetAppRevenueSummaryRequest $args
     * @return GetAppRevenueSummaryResponse
     */
    public function getAppRevenueSummary(GetAppRevenueSummaryRequest $args)
    {
        $result = parent::getAppRevenueSummary($args->toArray());
        return new GetAppRevenueSummaryResponse($result->toArray());
    }
}
