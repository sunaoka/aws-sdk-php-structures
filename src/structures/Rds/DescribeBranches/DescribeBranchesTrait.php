<?php

namespace Sunaoka\Aws\Structures\Rds\DescribeBranches;

trait DescribeBranchesTrait
{
    /**
     * @param DescribeBranchesRequest $args
     * @return DescribeBranchesResponse
     */
    public function describeBranches(DescribeBranchesRequest $args)
    {
        $result = parent::describeBranches($args->toArray());
        return new DescribeBranchesResponse($result->toArray());
    }
}
