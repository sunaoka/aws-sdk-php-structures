<?php

namespace Sunaoka\Aws\Structures\Rds\AddDBClusterToDBClusterGroup;

trait AddDBClusterToDBClusterGroupTrait
{
    /**
     * @param AddDBClusterToDBClusterGroupRequest $args
     * @return void
     */
    public function addDBClusterToDBClusterGroup(AddDBClusterToDBClusterGroupRequest $args)
    {
        parent::addDBClusterToDBClusterGroup($args->toArray());
    }
}
