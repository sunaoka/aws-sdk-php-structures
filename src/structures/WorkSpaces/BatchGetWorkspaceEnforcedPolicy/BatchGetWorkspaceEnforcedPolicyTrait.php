<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\BatchGetWorkspaceEnforcedPolicy;

trait BatchGetWorkspaceEnforcedPolicyTrait
{
    /**
     * @param BatchGetWorkspaceEnforcedPolicyRequest $args
     * @return BatchGetWorkspaceEnforcedPolicyResponse
     */
    public function batchGetWorkspaceEnforcedPolicy(BatchGetWorkspaceEnforcedPolicyRequest $args)
    {
        $result = parent::batchGetWorkspaceEnforcedPolicy($args->toArray());
        return new BatchGetWorkspaceEnforcedPolicyResponse($result->toArray());
    }
}
