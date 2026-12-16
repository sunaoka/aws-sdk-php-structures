<?php

namespace Sunaoka\Aws\Structures\CODA\UpdateAccessGroup;

trait UpdateAccessGroupTrait
{
    /**
     * @param UpdateAccessGroupRequest $args
     * @return UpdateAccessGroupResponse
     */
    public function updateAccessGroup(UpdateAccessGroupRequest $args)
    {
        $result = parent::updateAccessGroup($args->toArray());
        return new UpdateAccessGroupResponse($result->toArray());
    }
}
