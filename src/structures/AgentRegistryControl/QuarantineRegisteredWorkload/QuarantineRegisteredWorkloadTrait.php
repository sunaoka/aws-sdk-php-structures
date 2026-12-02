<?php

namespace Sunaoka\Aws\Structures\AgentRegistryControl\QuarantineRegisteredWorkload;

trait QuarantineRegisteredWorkloadTrait
{
    /**
     * @param QuarantineRegisteredWorkloadRequest $args
     * @return QuarantineRegisteredWorkloadResponse
     */
    public function quarantineRegisteredWorkload(QuarantineRegisteredWorkloadRequest $args)
    {
        $result = parent::quarantineRegisteredWorkload($args->toArray());
        return new QuarantineRegisteredWorkloadResponse($result->toArray());
    }
}
