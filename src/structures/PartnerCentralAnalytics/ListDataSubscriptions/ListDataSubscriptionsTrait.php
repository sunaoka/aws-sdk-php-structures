<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAnalytics\ListDataSubscriptions;

trait ListDataSubscriptionsTrait
{
    /**
     * @param ListDataSubscriptionsRequest $args
     * @return ListDataSubscriptionsResponse
     */
    public function listDataSubscriptions(ListDataSubscriptionsRequest $args)
    {
        $result = parent::listDataSubscriptions($args->toArray());
        return new ListDataSubscriptionsResponse($result->toArray());
    }
}
