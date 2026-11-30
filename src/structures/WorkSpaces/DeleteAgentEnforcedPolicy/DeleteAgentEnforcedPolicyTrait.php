<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\DeleteAgentEnforcedPolicy;

trait DeleteAgentEnforcedPolicyTrait
{
    /**
     * @param DeleteAgentEnforcedPolicyRequest $args
     * @return DeleteAgentEnforcedPolicyResponse
     */
    public function deleteAgentEnforcedPolicy(DeleteAgentEnforcedPolicyRequest $args)
    {
        $result = parent::deleteAgentEnforcedPolicy($args->toArray());
        return new DeleteAgentEnforcedPolicyResponse($result->toArray());
    }
}
