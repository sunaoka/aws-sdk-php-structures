<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetSubscriptionHistory;

trait GetSubscriptionHistoryTrait
{
    /**
     * @param GetSubscriptionHistoryRequest $args
     * @return GetSubscriptionHistoryResponse
     */
    public function getSubscriptionHistory(GetSubscriptionHistoryRequest $args)
    {
        $result = parent::getSubscriptionHistory($args->toArray());
        return new GetSubscriptionHistoryResponse($result->toArray());
    }
}
