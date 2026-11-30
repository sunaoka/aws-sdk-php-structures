<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\ListAnomalies\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int<0, max>|null $zeroCount
 * @property double|null $tailProbability
 */
class MetricCountDrop extends Shape
{
    /**
     * @param array{
     *     zeroCount?: int<0, max>|null,
     *     tailProbability?: double|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
