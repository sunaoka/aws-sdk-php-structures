<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAnalytics\GetDataSubscription;

trait GetDataSubscriptionTrait
{
    /**
     * @param GetDataSubscriptionRequest $args
     * @return GetDataSubscriptionResponse
     */
    public function getDataSubscription(GetDataSubscriptionRequest $args)
    {
        $result = parent::getDataSubscription($args->toArray());
        return new GetDataSubscriptionResponse($result->toArray());
    }
}
