<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\AssociateBusinessPlan;

trait AssociateBusinessPlanTrait
{
    /**
     * @param AssociateBusinessPlanRequest $args
     * @return AssociateBusinessPlanResponse
     */
    public function associateBusinessPlan(AssociateBusinessPlanRequest $args)
    {
        $result = parent::associateBusinessPlan($args->toArray());
        return new AssociateBusinessPlanResponse($result->toArray());
    }
}
