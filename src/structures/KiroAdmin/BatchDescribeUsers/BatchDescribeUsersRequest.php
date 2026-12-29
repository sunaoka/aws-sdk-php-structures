<?php

namespace Sunaoka\Aws\Structures\KiroAdmin\BatchDescribeUsers;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $profileArn
 * @property list<string> $userIds
 */
class BatchDescribeUsersRequest extends Request
{
    /**
     * @param array{
     *     profileArn: string,
     *     userIds: list<string>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
