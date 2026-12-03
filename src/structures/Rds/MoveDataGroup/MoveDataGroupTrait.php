<?php

namespace Sunaoka\Aws\Structures\Rds\MoveDataGroup;

trait MoveDataGroupTrait
{
    /**
     * @param MoveDataGroupRequest $args
     * @return MoveDataGroupResponse
     */
    public function moveDataGroup(MoveDataGroupRequest $args)
    {
        $result = parent::moveDataGroup($args->toArray());
        return new MoveDataGroupResponse($result->toArray());
    }
}
