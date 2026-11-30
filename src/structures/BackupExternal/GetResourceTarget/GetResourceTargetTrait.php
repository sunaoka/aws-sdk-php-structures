<?php

namespace Sunaoka\Aws\Structures\BackupExternal\GetResourceTarget;

trait GetResourceTargetTrait
{
    /**
     * @param GetResourceTargetRequest $args
     * @return GetResourceTargetResponse
     */
    public function getResourceTarget(GetResourceTargetRequest $args)
    {
        $result = parent::getResourceTarget($args->toArray());
        return new GetResourceTargetResponse($result->toArray());
    }
}
