<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\CreateBusinessPlan;

trait CreateBusinessPlanTrait
{
    /**
     * @param CreateBusinessPlanRequest $args
     * @return CreateBusinessPlanResponse
     */
    public function createBusinessPlan(CreateBusinessPlanRequest $args)
    {
        $result = parent::createBusinessPlan($args->toArray());
        return new CreateBusinessPlanResponse($result->toArray());
    }
}
