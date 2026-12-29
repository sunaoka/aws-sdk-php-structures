<?php

namespace Sunaoka\Aws\Structures\KiroAdmin\BatchDescribeGroups;

trait BatchDescribeGroupsTrait
{
    /**
     * @param BatchDescribeGroupsRequest $args
     * @return BatchDescribeGroupsResponse
     */
    public function batchDescribeGroups(BatchDescribeGroupsRequest $args)
    {
        $result = parent::batchDescribeGroups($args->toArray());
        return new BatchDescribeGroupsResponse($result->toArray());
    }
}
