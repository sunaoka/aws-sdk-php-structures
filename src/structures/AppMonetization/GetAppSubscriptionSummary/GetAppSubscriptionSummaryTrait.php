<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetAppSubscriptionSummary;

trait GetAppSubscriptionSummaryTrait
{
    /**
     * @param GetAppSubscriptionSummaryRequest $args
     * @return GetAppSubscriptionSummaryResponse
     */
    public function getAppSubscriptionSummary(GetAppSubscriptionSummaryRequest $args)
    {
        $result = parent::getAppSubscriptionSummary($args->toArray());
        return new GetAppSubscriptionSummaryResponse($result->toArray());
    }
}
