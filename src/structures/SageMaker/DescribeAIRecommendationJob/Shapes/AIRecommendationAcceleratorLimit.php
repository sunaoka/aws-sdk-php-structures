<?php

namespace Sunaoka\Aws\Structures\SageMaker\DescribeAIRecommendationJob\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property AIRecommendationNodeSelector $Selector
 * @property int<1, 8000> $MaxAcceleratorDevices
 */
class AIRecommendationAcceleratorLimit extends Shape
{
    /**
     * @param array{
     *     Selector: AIRecommendationNodeSelector,
     *     MaxAcceleratorDevices: int<1, 8000>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
