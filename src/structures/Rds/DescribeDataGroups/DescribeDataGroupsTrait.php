<?php

namespace Sunaoka\Aws\Structures\Rds\DescribeDataGroups;

trait DescribeDataGroupsTrait
{
    /**
     * @param DescribeDataGroupsRequest $args
     * @return DescribeDataGroupsResponse
     */
    public function describeDataGroups(DescribeDataGroupsRequest $args)
    {
        $result = parent::describeDataGroups($args->toArray());
        return new DescribeDataGroupsResponse($result->toArray());
    }
}
