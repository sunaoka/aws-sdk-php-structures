<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\AssociateAgentEnforcedPolicy;

trait AssociateAgentEnforcedPolicyTrait
{
    /**
     * @param AssociateAgentEnforcedPolicyRequest $args
     * @return AssociateAgentEnforcedPolicyResponse
     */
    public function associateAgentEnforcedPolicy(AssociateAgentEnforcedPolicyRequest $args)
    {
        $result = parent::associateAgentEnforcedPolicy($args->toArray());
        return new AssociateAgentEnforcedPolicyResponse($result->toArray());
    }
}
