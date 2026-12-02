<?php

namespace Sunaoka\Aws\Structures\Assurance\DeleteControlGroup;

trait DeleteControlGroupTrait
{
    /**
     * @param DeleteControlGroupRequest $args
     * @return DeleteControlGroupResponse
     */
    public function deleteControlGroup(DeleteControlGroupRequest $args)
    {
        $result = parent::deleteControlGroup($args->toArray());
        return new DeleteControlGroupResponse($result->toArray());
    }
}
