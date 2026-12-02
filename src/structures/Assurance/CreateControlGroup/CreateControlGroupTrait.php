<?php

namespace Sunaoka\Aws\Structures\Assurance\CreateControlGroup;

trait CreateControlGroupTrait
{
    /**
     * @param CreateControlGroupRequest $args
     * @return CreateControlGroupResponse
     */
    public function createControlGroup(CreateControlGroupRequest $args)
    {
        $result = parent::createControlGroup($args->toArray());
        return new CreateControlGroupResponse($result->toArray());
    }
}
