<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAnalytics\CreateDataSubscription;

trait CreateDataSubscriptionTrait
{
    /**
     * @param CreateDataSubscriptionRequest $args
     * @return CreateDataSubscriptionResponse
     */
    public function createDataSubscription(CreateDataSubscriptionRequest $args)
    {
        $result = parent::createDataSubscription($args->toArray());
        return new CreateDataSubscriptionResponse($result->toArray());
    }
}
