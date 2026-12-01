<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListGitBranches;

trait ListGitBranchesTrait
{
    /**
     * @param ListGitBranchesRequest $args
     * @return ListGitBranchesResponse
     */
    public function listGitBranches(ListGitBranchesRequest $args)
    {
        $result = parent::listGitBranches($args->toArray());
        return new ListGitBranchesResponse($result->toArray());
    }
}
