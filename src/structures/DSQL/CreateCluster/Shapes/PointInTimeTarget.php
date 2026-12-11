<?php

namespace Sunaoka\Aws\Structures\DSQL\CreateCluster\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property \Aws\Api\DateTimeResult|null $timestamp
 * @property Timespec|null $timespec
 */
class PointInTimeTarget extends Shape
{
    /**
     * @param array{
     *     timestamp?: \Aws\Api\DateTimeResult|null,
     *     timespec?: Timespec|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
