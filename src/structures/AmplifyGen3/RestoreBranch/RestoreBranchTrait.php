<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\RestoreBranch;

trait RestoreBranchTrait
{
    /**
     * @param RestoreBranchRequest $args
     * @return RestoreBranchResponse
     */
    public function restoreBranch(RestoreBranchRequest $args)
    {
        $result = parent::restoreBranch($args->toArray());
        return new RestoreBranchResponse($result->toArray());
    }
}
