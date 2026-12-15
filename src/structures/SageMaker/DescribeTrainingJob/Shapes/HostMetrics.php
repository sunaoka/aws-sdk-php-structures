<?php

namespace Sunaoka\Aws\Structures\SageMaker\DescribeTrainingJob\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'DISABLED'|'BASIC'|'ADVANCED' $MetricLevel
 */
class HostMetrics extends Shape
{
    /**
     * @param array{MetricLevel: 'DISABLED'|'BASIC'|'ADVANCED'} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
