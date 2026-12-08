<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\GetBusinessPlanSubmissionTask;

trait GetBusinessPlanSubmissionTaskTrait
{
    /**
     * @param GetBusinessPlanSubmissionTaskRequest $args
     * @return GetBusinessPlanSubmissionTaskResponse
     */
    public function getBusinessPlanSubmissionTask(GetBusinessPlanSubmissionTaskRequest $args)
    {
        $result = parent::getBusinessPlanSubmissionTask($args->toArray());
        return new GetBusinessPlanSubmissionTaskResponse($result->toArray());
    }
}
