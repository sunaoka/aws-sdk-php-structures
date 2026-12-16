<?php

namespace Sunaoka\Aws\Structures\CODA\DeleteAccessGroup;

trait DeleteAccessGroupTrait
{
    /**
     * @param DeleteAccessGroupRequest $args
     * @return DeleteAccessGroupResponse
     */
    public function deleteAccessGroup(DeleteAccessGroupRequest $args)
    {
        $result = parent::deleteAccessGroup($args->toArray());
        return new DeleteAccessGroupResponse($result->toArray());
    }
}
