<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetBranch;

trait GetBranchTrait
{
    /**
     * @param GetBranchRequest $args
     * @return GetBranchResponse
     */
    public function getBranch(GetBranchRequest $args)
    {
        $result = parent::getBranch($args->toArray());
        return new GetBranchResponse($result->toArray());
    }
}
