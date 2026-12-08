<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\DisassociateBusinessPlan;

trait DisassociateBusinessPlanTrait
{
    /**
     * @param DisassociateBusinessPlanRequest $args
     * @return DisassociateBusinessPlanResponse
     */
    public function disassociateBusinessPlan(DisassociateBusinessPlanRequest $args)
    {
        $result = parent::disassociateBusinessPlan($args->toArray());
        return new DisassociateBusinessPlanResponse($result->toArray());
    }
}
