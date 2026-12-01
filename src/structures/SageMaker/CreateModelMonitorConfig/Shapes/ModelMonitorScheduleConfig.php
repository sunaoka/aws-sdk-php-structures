<?php

namespace Sunaoka\Aws\Structures\SageMaker\CreateModelMonitorConfig\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $ScheduleExpression
 */
class ModelMonitorScheduleConfig extends Shape
{
    /**
     * @param array{ScheduleExpression: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
