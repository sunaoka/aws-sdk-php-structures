<?php

namespace Sunaoka\Aws\Structures\KiroAdmin\BatchDescribeUsers\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $userId
 * @property 'NOT_FOUND'|'INTERNAL_FAILURE' $code
 * @property string $message
 */
class BatchDescribeUsersError extends Shape
{
    /**
     * @param array{
     *     userId: string,
     *     code: 'NOT_FOUND'|'INTERNAL_FAILURE',
     *     message: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
