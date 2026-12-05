<?php

namespace Sunaoka\Aws\Structures\MarketplaceReporting\DeleteDataSubscription;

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
