<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\CreateWorkspaceEnforcedPolicy;

trait CreateWorkspaceEnforcedPolicyTrait
{
    /**
     * @param CreateWorkspaceEnforcedPolicyRequest $args
     * @return CreateWorkspaceEnforcedPolicyResponse
     */
    public function createWorkspaceEnforcedPolicy(CreateWorkspaceEnforcedPolicyRequest $args)
    {
        $result = parent::createWorkspaceEnforcedPolicy($args->toArray());
        return new CreateWorkspaceEnforcedPolicyResponse($result->toArray());
    }
}
