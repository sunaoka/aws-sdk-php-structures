<?php

namespace Sunaoka\Aws\Structures\CODA\ListAccessGroups;

trait ListAccessGroupsTrait
{
    /**
     * @param ListAccessGroupsRequest $args
     * @return ListAccessGroupsResponse
     */
    public function listAccessGroups(ListAccessGroupsRequest $args)
    {
        $result = parent::listAccessGroups($args->toArray());
        return new ListAccessGroupsResponse($result->toArray());
    }
}
