<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListPlanViolations;

trait ListPlanViolationsTrait
{
    /**
     * @param ListPlanViolationsRequest $args
     * @return ListPlanViolationsResponse
     */
    public function listPlanViolations(ListPlanViolationsRequest $args)
    {
        $result = parent::listPlanViolations($args->toArray());
        return new ListPlanViolationsResponse($result->toArray());
    }
}
