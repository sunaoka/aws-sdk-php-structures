<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\UpdateBusinessPlan;

trait UpdateBusinessPlanTrait
{
    /**
     * @param UpdateBusinessPlanRequest $args
     * @return UpdateBusinessPlanResponse
     */
    public function updateBusinessPlan(UpdateBusinessPlanRequest $args)
    {
        $result = parent::updateBusinessPlan($args->toArray());
        return new UpdateBusinessPlanResponse($result->toArray());
    }
}
