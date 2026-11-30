<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\BatchGetAgentRuntime;

trait BatchGetAgentRuntimeTrait
{
    /**
     * @param BatchGetAgentRuntimeRequest $args
     * @return BatchGetAgentRuntimeResponse
     */
    public function batchGetAgentRuntime(BatchGetAgentRuntimeRequest $args)
    {
        $result = parent::batchGetAgentRuntime($args->toArray());
        return new BatchGetAgentRuntimeResponse($result->toArray());
    }
}
