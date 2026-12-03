<?php

namespace Sunaoka\Aws\Structures\Rds\DeleteDataGroup;

trait DeleteDataGroupTrait
{
    /**
     * @param DeleteDataGroupRequest $args
     * @return DeleteDataGroupResponse
     */
    public function deleteDataGroup(DeleteDataGroupRequest $args)
    {
        $result = parent::deleteDataGroup($args->toArray());
        return new DeleteDataGroupResponse($result->toArray());
    }
}
