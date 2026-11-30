<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\CreateAgentEnforcedPolicy;

trait CreateAgentEnforcedPolicyTrait
{
    /**
     * @param CreateAgentEnforcedPolicyRequest $args
     * @return CreateAgentEnforcedPolicyResponse
     */
    public function createAgentEnforcedPolicy(CreateAgentEnforcedPolicyRequest $args)
    {
        $result = parent::createAgentEnforcedPolicy($args->toArray());
        return new CreateAgentEnforcedPolicyResponse($result->toArray());
    }
}
