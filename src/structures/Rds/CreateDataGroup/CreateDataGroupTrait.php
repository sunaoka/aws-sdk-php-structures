<?php

namespace Sunaoka\Aws\Structures\Rds\CreateDataGroup;

trait CreateDataGroupTrait
{
    /**
     * @param CreateDataGroupRequest $args
     * @return CreateDataGroupResponse
     */
    public function createDataGroup(CreateDataGroupRequest $args)
    {
        $result = parent::createDataGroup($args->toArray());
        return new CreateDataGroupResponse($result->toArray());
    }
}
