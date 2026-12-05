<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAnalytics\DeleteDataSubscription;

trait DeleteDataSubscriptionTrait
{
    /**
     * @param DeleteDataSubscriptionRequest $args
     * @return DeleteDataSubscriptionResponse
     */
    public function deleteDataSubscription(DeleteDataSubscriptionRequest $args)
    {
        $result = parent::deleteDataSubscription($args->toArray());
        return new DeleteDataSubscriptionResponse($result->toArray());
    }
}
