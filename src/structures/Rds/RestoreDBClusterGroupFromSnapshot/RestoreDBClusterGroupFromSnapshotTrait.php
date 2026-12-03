<?php

namespace Sunaoka\Aws\Structures\Rds\RestoreDBClusterGroupFromSnapshot;

trait RestoreDBClusterGroupFromSnapshotTrait
{
    /**
     * @param RestoreDBClusterGroupFromSnapshotRequest $args
     * @return RestoreDBClusterGroupFromSnapshotResponse
     */
    public function restoreDBClusterGroupFromSnapshot(RestoreDBClusterGroupFromSnapshotRequest $args)
    {
        $result = parent::restoreDBClusterGroupFromSnapshot($args->toArray());
        return new RestoreDBClusterGroupFromSnapshotResponse($result->toArray());
    }
}
