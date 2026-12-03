<?php

namespace Sunaoka\Aws\Structures\Rds\ModifyDBClusterGroup;

trait ModifyDBClusterGroupTrait
{
    /**
     * @param ModifyDBClusterGroupRequest $args
     * @return ModifyDBClusterGroupResponse
     */
    public function modifyDBClusterGroup(ModifyDBClusterGroupRequest $args)
    {
        $result = parent::modifyDBClusterGroup($args->toArray());
        return new ModifyDBClusterGroupResponse($result->toArray());
    }
}
