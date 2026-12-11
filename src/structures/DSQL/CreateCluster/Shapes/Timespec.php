<?php

namespace Sunaoka\Aws\Structures\DSQL\CreateCluster\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int<0, 253402300799> $seconds
 * @property int<0, 999999999>|null $nanoseconds
 */
class Timespec extends Shape
{
    /**
     * @param array{
     *     seconds: int<0, 253402300799>,
     *     nanoseconds?: int<0, 999999999>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
