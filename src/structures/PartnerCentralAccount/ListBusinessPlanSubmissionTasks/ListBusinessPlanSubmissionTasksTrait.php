<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\ListBusinessPlanSubmissionTasks;

trait ListBusinessPlanSubmissionTasksTrait
{
    /**
     * @param ListBusinessPlanSubmissionTasksRequest $args
     * @return ListBusinessPlanSubmissionTasksResponse
     */
    public function listBusinessPlanSubmissionTasks(ListBusinessPlanSubmissionTasksRequest $args)
    {
        $result = parent::listBusinessPlanSubmissionTasks($args->toArray());
        return new ListBusinessPlanSubmissionTasksResponse($result->toArray());
    }
}
