<?php

namespace Sunaoka\Aws\Structures\Rds\RestoreDBClusterGroupToPointInTime;

trait RestoreDBClusterGroupToPointInTimeTrait
{
    /**
     * @param RestoreDBClusterGroupToPointInTimeRequest $args
     * @return RestoreDBClusterGroupToPointInTimeResponse
     */
    public function restoreDBClusterGroupToPointInTime(RestoreDBClusterGroupToPointInTimeRequest $args)
    {
        $result = parent::restoreDBClusterGroupToPointInTime($args->toArray());
        return new RestoreDBClusterGroupToPointInTimeResponse($result->toArray());
    }
}
