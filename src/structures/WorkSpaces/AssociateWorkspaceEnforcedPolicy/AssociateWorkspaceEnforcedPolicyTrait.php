<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\AssociateWorkspaceEnforcedPolicy;

trait AssociateWorkspaceEnforcedPolicyTrait
{
    /**
     * @param AssociateWorkspaceEnforcedPolicyRequest $args
     * @return AssociateWorkspaceEnforcedPolicyResponse
     */
    public function associateWorkspaceEnforcedPolicy(AssociateWorkspaceEnforcedPolicyRequest $args)
    {
        $result = parent::associateWorkspaceEnforcedPolicy($args->toArray());
        return new AssociateWorkspaceEnforcedPolicyResponse($result->toArray());
    }
}
