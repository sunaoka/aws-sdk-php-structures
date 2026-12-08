<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\GetBusinessPlan;

trait GetBusinessPlanTrait
{
    /**
     * @param GetBusinessPlanRequest $args
     * @return GetBusinessPlanResponse
     */
    public function getBusinessPlan(GetBusinessPlanRequest $args)
    {
        $result = parent::getBusinessPlan($args->toArray());
        return new GetBusinessPlanResponse($result->toArray());
    }
}
