<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\ListBusinessPlans;

trait ListBusinessPlansTrait
{
    /**
     * @param ListBusinessPlansRequest $args
     * @return ListBusinessPlansResponse
     */
    public function listBusinessPlans(ListBusinessPlansRequest $args)
    {
        $result = parent::listBusinessPlans($args->toArray());
        return new ListBusinessPlansResponse($result->toArray());
    }
}
