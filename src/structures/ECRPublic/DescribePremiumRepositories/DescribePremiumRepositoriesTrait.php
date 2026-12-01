<?php

namespace Sunaoka\Aws\Structures\ECRPublic\DescribePremiumRepositories;

trait DescribePremiumRepositoriesTrait
{
    /**
     * @param DescribePremiumRepositoriesRequest $args
     * @return DescribePremiumRepositoriesResponse
     */
    public function describePremiumRepositories(DescribePremiumRepositoriesRequest $args)
    {
        $result = parent::describePremiumRepositories($args->toArray());
        return new DescribePremiumRepositoriesResponse($result->toArray());
    }
}
