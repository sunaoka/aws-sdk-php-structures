<?php

namespace Sunaoka\Aws\Structures\Assurance\ListControlGroups;

trait ListControlGroupsTrait
{
    /**
     * @param ListControlGroupsRequest $args
     * @return ListControlGroupsResponse
     */
    public function listControlGroups(ListControlGroupsRequest $args)
    {
        $result = parent::listControlGroups($args->toArray());
        return new ListControlGroupsResponse($result->toArray());
    }
}
