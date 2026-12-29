<?php

namespace Sunaoka\Aws\Structures\KiroAdmin\BatchDescribeUsers;

trait BatchDescribeUsersTrait
{
    /**
     * @param BatchDescribeUsersRequest $args
     * @return BatchDescribeUsersResponse
     */
    public function batchDescribeUsers(BatchDescribeUsersRequest $args)
    {
        $result = parent::batchDescribeUsers($args->toArray());
        return new BatchDescribeUsersResponse($result->toArray());
    }
}
