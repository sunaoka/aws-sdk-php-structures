<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\GetBusinessPlanAttachmentImportTask;

trait GetBusinessPlanAttachmentImportTaskTrait
{
    /**
     * @param GetBusinessPlanAttachmentImportTaskRequest $args
     * @return GetBusinessPlanAttachmentImportTaskResponse
     */
    public function getBusinessPlanAttachmentImportTask(GetBusinessPlanAttachmentImportTaskRequest $args)
    {
        $result = parent::getBusinessPlanAttachmentImportTask($args->toArray());
        return new GetBusinessPlanAttachmentImportTaskResponse($result->toArray());
    }
}
