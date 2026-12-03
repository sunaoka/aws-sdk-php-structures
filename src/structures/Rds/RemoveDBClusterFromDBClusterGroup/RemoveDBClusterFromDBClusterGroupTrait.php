<?php

namespace Sunaoka\Aws\Structures\Rds\RemoveDBClusterFromDBClusterGroup;

trait RemoveDBClusterFromDBClusterGroupTrait
{
    /**
     * @param RemoveDBClusterFromDBClusterGroupRequest $args
     * @return void
     */
    public function removeDBClusterFromDBClusterGroup(RemoveDBClusterFromDBClusterGroupRequest $args)
    {
        parent::removeDBClusterFromDBClusterGroup($args->toArray());
    }
}
