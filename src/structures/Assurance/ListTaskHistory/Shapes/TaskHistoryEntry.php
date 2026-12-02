<?php

namespace Sunaoka\Aws\Structures\Assurance\ListTaskHistory\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $comment
 * @property string $modifiedBy
 * @property \Aws\Api\DateTimeResult $updatedAt
 */
class TaskHistoryEntry extends Shape
{
    /**
     * @param array{
     *     comment: string,
     *     modifiedBy: string,
     *     updatedAt: \Aws\Api\DateTimeResult
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
