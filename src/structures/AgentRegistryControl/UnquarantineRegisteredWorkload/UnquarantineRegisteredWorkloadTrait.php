<?php

namespace Sunaoka\Aws\Structures\AgentRegistryControl\UnquarantineRegisteredWorkload;

trait UnquarantineRegisteredWorkloadTrait
{
    /**
     * @param UnquarantineRegisteredWorkloadRequest $args
     * @return UnquarantineRegisteredWorkloadResponse
     */
    public function unquarantineRegisteredWorkload(UnquarantineRegisteredWorkloadRequest $args)
    {
        $result = parent::unquarantineRegisteredWorkload($args->toArray());
        return new UnquarantineRegisteredWorkloadResponse($result->toArray());
    }
}
