<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\BatchGetAgentEnforcedPolicy;

trait BatchGetAgentEnforcedPolicyTrait
{
    /**
     * @param BatchGetAgentEnforcedPolicyRequest $args
     * @return BatchGetAgentEnforcedPolicyResponse
     */
    public function batchGetAgentEnforcedPolicy(BatchGetAgentEnforcedPolicyRequest $args)
    {
        $result = parent::batchGetAgentEnforcedPolicy($args->toArray());
        return new BatchGetAgentEnforcedPolicyResponse($result->toArray());
    }
}
