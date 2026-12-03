<?php

namespace Sunaoka\Aws\Structures\Rds\CreateDBClusterGroupSnapshot;

trait CreateDBClusterGroupSnapshotTrait
{
    /**
     * @param CreateDBClusterGroupSnapshotRequest $args
     * @return CreateDBClusterGroupSnapshotResponse
     */
    public function createDBClusterGroupSnapshot(CreateDBClusterGroupSnapshotRequest $args)
    {
        $result = parent::createDBClusterGroupSnapshot($args->toArray());
        return new CreateDBClusterGroupSnapshotResponse($result->toArray());
    }
}
