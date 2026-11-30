<?php

namespace Sunaoka\Aws\Structures\BackupExternal\DeleteResourceTarget;

trait DeleteResourceTargetTrait
{
    /**
     * @param DeleteResourceTargetRequest $args
     * @return DeleteResourceTargetResponse
     */
    public function deleteResourceTarget(DeleteResourceTargetRequest $args)
    {
        $result = parent::deleteResourceTarget($args->toArray());
        return new DeleteResourceTargetResponse($result->toArray());
    }
}
