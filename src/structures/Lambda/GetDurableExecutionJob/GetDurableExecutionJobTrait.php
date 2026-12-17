<?php

namespace Sunaoka\Aws\Structures\Lambda\GetDurableExecutionJob;

trait GetDurableExecutionJobTrait
{
    /**
     * @param GetDurableExecutionJobRequest $args
     * @return GetDurableExecutionJobResponse
     */
    public function getDurableExecutionJob(GetDurableExecutionJobRequest $args)
    {
        $result = parent::getDurableExecutionJob($args->toArray());
        return new GetDurableExecutionJobResponse($result->toArray());
    }
}
