<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\CancelBusinessPlanSubmissionTask;

trait CancelBusinessPlanSubmissionTaskTrait
{
    /**
     * @param CancelBusinessPlanSubmissionTaskRequest $args
     * @return CancelBusinessPlanSubmissionTaskResponse
     */
    public function cancelBusinessPlanSubmissionTask(CancelBusinessPlanSubmissionTaskRequest $args)
    {
        $result = parent::cancelBusinessPlanSubmissionTask($args->toArray());
        return new CancelBusinessPlanSubmissionTaskResponse($result->toArray());
    }
}
