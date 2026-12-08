<?php

namespace Sunaoka\Aws\Structures\SageMaker\UpdateModelMonitorConfig\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property double $SamplingPercentage
 * @property int<1, 10000>|null $MaxRecords
 */
class ModelMonitorSampling extends Shape
{
    /**
     * @param array{
     *     SamplingPercentage: double,
     *     MaxRecords?: int<1, 10000>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
