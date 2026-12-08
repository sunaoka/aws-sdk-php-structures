<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\CancelBusinessPlan;

trait CancelBusinessPlanTrait
{
    /**
     * @param CancelBusinessPlanRequest $args
     * @return CancelBusinessPlanResponse
     */
    public function cancelBusinessPlan(CancelBusinessPlanRequest $args)
    {
        $result = parent::cancelBusinessPlan($args->toArray());
        return new CancelBusinessPlanResponse($result->toArray());
    }
}
