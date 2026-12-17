<?php

namespace Sunaoka\Aws\Structures\Lambda\ListDurableExecutionJobs;

trait ListDurableExecutionJobsTrait
{
    /**
     * @param ListDurableExecutionJobsRequest $args
     * @return ListDurableExecutionJobsResponse
     */
    public function listDurableExecutionJobs(ListDurableExecutionJobsRequest $args)
    {
        $result = parent::listDurableExecutionJobs($args->toArray());
        return new ListDurableExecutionJobsResponse($result->toArray());
    }
}
