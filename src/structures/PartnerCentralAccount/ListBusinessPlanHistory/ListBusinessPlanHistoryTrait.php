<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\ListBusinessPlanHistory;

trait ListBusinessPlanHistoryTrait
{
    /**
     * @param ListBusinessPlanHistoryRequest $args
     * @return ListBusinessPlanHistoryResponse
     */
    public function listBusinessPlanHistory(ListBusinessPlanHistoryRequest $args)
    {
        $result = parent::listBusinessPlanHistory($args->toArray());
        return new ListBusinessPlanHistoryResponse($result->toArray());
    }
}
