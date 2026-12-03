<?php

namespace Sunaoka\Aws\Structures\Rds\DescribeDBClusterSnapshotDataGroups;

trait DescribeDBClusterSnapshotDataGroupsTrait
{
    /**
     * @param DescribeDBClusterSnapshotDataGroupsRequest $args
     * @return DescribeDBClusterSnapshotDataGroupsResponse
     */
    public function describeDBClusterSnapshotDataGroups(DescribeDBClusterSnapshotDataGroupsRequest $args)
    {
        $result = parent::describeDBClusterSnapshotDataGroups($args->toArray());
        return new DescribeDBClusterSnapshotDataGroupsResponse($result->toArray());
    }
}
