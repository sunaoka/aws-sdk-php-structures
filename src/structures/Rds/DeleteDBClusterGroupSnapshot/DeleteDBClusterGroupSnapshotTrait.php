<?php

namespace Sunaoka\Aws\Structures\Rds\DeleteDBClusterGroupSnapshot;

trait DeleteDBClusterGroupSnapshotTrait
{
    /**
     * @param DeleteDBClusterGroupSnapshotRequest $args
     * @return DeleteDBClusterGroupSnapshotResponse
     */
    public function deleteDBClusterGroupSnapshot(DeleteDBClusterGroupSnapshotRequest $args)
    {
        $result = parent::deleteDBClusterGroupSnapshot($args->toArray());
        return new DeleteDBClusterGroupSnapshotResponse($result->toArray());
    }
}
