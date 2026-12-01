<?php

namespace Sunaoka\Aws\Structures\ECRPublic\DescribeEntitledRepositories;

trait DescribeEntitledRepositoriesTrait
{
    /**
     * @param DescribeEntitledRepositoriesRequest $args
     * @return DescribeEntitledRepositoriesResponse
     */
    public function describeEntitledRepositories(DescribeEntitledRepositoriesRequest $args)
    {
        $result = parent::describeEntitledRepositories($args->toArray());
        return new DescribeEntitledRepositoriesResponse($result->toArray());
    }
}
