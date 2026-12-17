<?php

namespace Sunaoka\Aws\Structures\Lambda\CancelDurableExecutionJob;

trait CancelDurableExecutionJobTrait
{
    /**
     * @param CancelDurableExecutionJobRequest $args
     * @return CancelDurableExecutionJobResponse
     */
    public function cancelDurableExecutionJob(CancelDurableExecutionJobRequest $args)
    {
        $result = parent::cancelDurableExecutionJob($args->toArray());
        return new CancelDurableExecutionJobResponse($result->toArray());
    }
}
