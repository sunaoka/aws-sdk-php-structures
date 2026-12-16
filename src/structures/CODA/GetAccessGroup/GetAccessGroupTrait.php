<?php

namespace Sunaoka\Aws\Structures\CODA\GetAccessGroup;

trait GetAccessGroupTrait
{
    /**
     * @param GetAccessGroupRequest $args
     * @return GetAccessGroupResponse
     */
    public function getAccessGroup(GetAccessGroupRequest $args)
    {
        $result = parent::getAccessGroup($args->toArray());
        return new GetAccessGroupResponse($result->toArray());
    }
}
