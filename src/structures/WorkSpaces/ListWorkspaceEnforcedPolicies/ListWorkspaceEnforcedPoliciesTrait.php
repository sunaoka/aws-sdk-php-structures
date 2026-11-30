<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\ListWorkspaceEnforcedPolicies;

trait ListWorkspaceEnforcedPoliciesTrait
{
    /**
     * @param ListWorkspaceEnforcedPoliciesRequest $args
     * @return ListWorkspaceEnforcedPoliciesResponse
     */
    public function listWorkspaceEnforcedPolicies(ListWorkspaceEnforcedPoliciesRequest $args)
    {
        $result = parent::listWorkspaceEnforcedPolicies($args->toArray());
        return new ListWorkspaceEnforcedPoliciesResponse($result->toArray());
    }
}
