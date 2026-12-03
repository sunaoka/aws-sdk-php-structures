<?php

namespace Sunaoka\Aws\Structures\Rds\DescribeDBClusterGroups;

trait DescribeDBClusterGroupsTrait
{
    /**
     * @param DescribeDBClusterGroupsRequest $args
     * @return DescribeDBClusterGroupsResponse
     */
    public function describeDBClusterGroups(DescribeDBClusterGroupsRequest $args)
    {
        $result = parent::describeDBClusterGroups($args->toArray());
        return new DescribeDBClusterGroupsResponse($result->toArray());
    }
}
