<?php

namespace Sunaoka\Aws\Structures\KiroAdmin\BatchDescribeGroups;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $profileArn
 * @property list<string> $groupIds
 */
class BatchDescribeGroupsRequest extends Request
{
    /**
     * @param array{
     *     profileArn: string,
     *     groupIds: list<string>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
