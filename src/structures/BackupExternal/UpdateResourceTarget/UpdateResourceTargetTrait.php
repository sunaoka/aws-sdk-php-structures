<?php

namespace Sunaoka\Aws\Structures\BackupExternal\UpdateResourceTarget;

trait UpdateResourceTargetTrait
{
    /**
     * @param UpdateResourceTargetRequest $args
     * @return UpdateResourceTargetResponse
     */
    public function updateResourceTarget(UpdateResourceTargetRequest $args)
    {
        $result = parent::updateResourceTarget($args->toArray());
        return new UpdateResourceTargetResponse($result->toArray());
    }
}
