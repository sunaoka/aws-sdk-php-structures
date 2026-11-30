<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetAppInfraCostSummary;

trait GetAppInfraCostSummaryTrait
{
    /**
     * @param GetAppInfraCostSummaryRequest $args
     * @return GetAppInfraCostSummaryResponse
     */
    public function getAppInfraCostSummary(GetAppInfraCostSummaryRequest $args)
    {
        $result = parent::getAppInfraCostSummary($args->toArray());
        return new GetAppInfraCostSummaryResponse($result->toArray());
    }
}
