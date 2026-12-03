<?php

namespace Sunaoka\Aws\Structures\Rds\DeleteDBClusterGroup;

trait DeleteDBClusterGroupTrait
{
    /**
     * @param DeleteDBClusterGroupRequest $args
     * @return DeleteDBClusterGroupResponse
     */
    public function deleteDBClusterGroup(DeleteDBClusterGroupRequest $args)
    {
        $result = parent::deleteDBClusterGroup($args->toArray());
        return new DeleteDBClusterGroupResponse($result->toArray());
    }
}
