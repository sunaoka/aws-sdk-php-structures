<?php

namespace Sunaoka\Aws\Structures\CODA\CreateAccessGroup;

trait CreateAccessGroupTrait
{
    /**
     * @param CreateAccessGroupRequest $args
     * @return CreateAccessGroupResponse
     */
    public function createAccessGroup(CreateAccessGroupRequest $args)
    {
        $result = parent::createAccessGroup($args->toArray());
        return new CreateAccessGroupResponse($result->toArray());
    }
}
