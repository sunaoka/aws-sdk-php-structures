<?php

namespace Sunaoka\Aws\Structures\Assurance\GetControlGroup;

trait GetControlGroupTrait
{
    /**
     * @param GetControlGroupRequest $args
     * @return GetControlGroupResponse
     */
    public function getControlGroup(GetControlGroupRequest $args)
    {
        $result = parent::getControlGroup($args->toArray());
        return new GetControlGroupResponse($result->toArray());
    }
}
