<?php

namespace Sunaoka\Aws\Structures\Rds\DescribeDBClusterGroupSnapshots;

trait DescribeDBClusterGroupSnapshotsTrait
{
    /**
     * @param DescribeDBClusterGroupSnapshotsRequest $args
     * @return DescribeDBClusterGroupSnapshotsResponse
     */
    public function describeDBClusterGroupSnapshots(DescribeDBClusterGroupSnapshotsRequest $args)
    {
        $result = parent::describeDBClusterGroupSnapshots($args->toArray());
        return new DescribeDBClusterGroupSnapshotsResponse($result->toArray());
    }
}
