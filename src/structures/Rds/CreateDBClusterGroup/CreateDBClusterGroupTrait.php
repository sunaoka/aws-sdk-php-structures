<?php

namespace Sunaoka\Aws\Structures\Rds\CreateDBClusterGroup;

trait CreateDBClusterGroupTrait
{
    /**
     * @param CreateDBClusterGroupRequest $args
     * @return CreateDBClusterGroupResponse
     */
    public function createDBClusterGroup(CreateDBClusterGroupRequest $args)
    {
        $result = parent::createDBClusterGroup($args->toArray());
        return new CreateDBClusterGroupResponse($result->toArray());
    }
}
