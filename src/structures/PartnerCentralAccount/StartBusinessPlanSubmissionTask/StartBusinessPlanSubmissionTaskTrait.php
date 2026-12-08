<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\StartBusinessPlanSubmissionTask;

trait StartBusinessPlanSubmissionTaskTrait
{
    /**
     * @param StartBusinessPlanSubmissionTaskRequest $args
     * @return StartBusinessPlanSubmissionTaskResponse
     */
    public function startBusinessPlanSubmissionTask(StartBusinessPlanSubmissionTaskRequest $args)
    {
        $result = parent::startBusinessPlanSubmissionTask($args->toArray());
        return new StartBusinessPlanSubmissionTaskResponse($result->toArray());
    }
}
