<?php

namespace Sunaoka\Aws\Structures\KiroAdmin\BatchDescribeGroups\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $groupId
 * @property 'NOT_FOUND'|'INTERNAL_FAILURE' $code
 * @property string $message
 */
class BatchDescribeGroupsError extends Shape
{
    /**
     * @param array{
     *     groupId: string,
     *     code: 'NOT_FOUND'|'INTERNAL_FAILURE',
     *     message: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
