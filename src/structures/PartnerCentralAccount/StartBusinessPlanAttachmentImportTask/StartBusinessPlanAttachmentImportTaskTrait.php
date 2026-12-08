<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\StartBusinessPlanAttachmentImportTask;

trait StartBusinessPlanAttachmentImportTaskTrait
{
    /**
     * @param StartBusinessPlanAttachmentImportTaskRequest $args
     * @return StartBusinessPlanAttachmentImportTaskResponse
     */
    public function startBusinessPlanAttachmentImportTask(StartBusinessPlanAttachmentImportTaskRequest $args)
    {
        $result = parent::startBusinessPlanAttachmentImportTask($args->toArray());
        return new StartBusinessPlanAttachmentImportTaskResponse($result->toArray());
    }
}
