<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\DeleteWorkspaceEnforcedPolicy;

trait DeleteWorkspaceEnforcedPolicyTrait
{
    /**
     * @param DeleteWorkspaceEnforcedPolicyRequest $args
     * @return DeleteWorkspaceEnforcedPolicyResponse
     */
    public function deleteWorkspaceEnforcedPolicy(DeleteWorkspaceEnforcedPolicyRequest $args)
    {
        $result = parent::deleteWorkspaceEnforcedPolicy($args->toArray());
        return new DeleteWorkspaceEnforcedPolicyResponse($result->toArray());
    }
}
