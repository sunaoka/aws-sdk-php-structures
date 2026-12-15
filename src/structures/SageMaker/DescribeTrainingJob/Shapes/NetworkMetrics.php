<?php

namespace Sunaoka\Aws\Structures\SageMaker\DescribeTrainingJob\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'DISABLED'|'ENABLED' $MetricLevel
 */
class NetworkMetrics extends Shape
{
    /**
     * @param array{MetricLevel: 'DISABLED'|'ENABLED'} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
