<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\ListBusinessPlanAttachmentImportTasks;

trait ListBusinessPlanAttachmentImportTasksTrait
{
    /**
     * @param ListBusinessPlanAttachmentImportTasksRequest $args
     * @return ListBusinessPlanAttachmentImportTasksResponse
     */
    public function listBusinessPlanAttachmentImportTasks(ListBusinessPlanAttachmentImportTasksRequest $args)
    {
        $result = parent::listBusinessPlanAttachmentImportTasks($args->toArray());
        return new ListBusinessPlanAttachmentImportTasksResponse($result->toArray());
    }
}
