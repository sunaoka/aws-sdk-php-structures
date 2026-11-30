<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\ListAgentEnforcedPolicies;

trait ListAgentEnforcedPoliciesTrait
{
    /**
     * @param ListAgentEnforcedPoliciesRequest $args
     * @return ListAgentEnforcedPoliciesResponse
     */
    public function listAgentEnforcedPolicies(ListAgentEnforcedPoliciesRequest $args)
    {
        $result = parent::listAgentEnforcedPolicies($args->toArray());
        return new ListAgentEnforcedPoliciesResponse($result->toArray());
    }
}
