<?php

namespace Sunaoka\Aws\Structures\Rds\ModifyDataGroup;

trait ModifyDataGroupTrait
{
    /**
     * @param ModifyDataGroupRequest $args
     * @return ModifyDataGroupResponse
     */
    public function modifyDataGroup(ModifyDataGroupRequest $args)
    {
        $result = parent::modifyDataGroup($args->toArray());
        return new ModifyDataGroupResponse($result->toArray());
    }
}
