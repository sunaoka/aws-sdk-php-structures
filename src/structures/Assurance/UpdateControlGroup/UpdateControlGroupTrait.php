<?php

namespace Sunaoka\Aws\Structures\Assurance\UpdateControlGroup;

trait UpdateControlGroupTrait
{
    /**
     * @param UpdateControlGroupRequest $args
     * @return UpdateControlGroupResponse
     */
    public function updateControlGroup(UpdateControlGroupRequest $args)
    {
        $result = parent::updateControlGroup($args->toArray());
        return new UpdateControlGroupResponse($result->toArray());
    }
}
