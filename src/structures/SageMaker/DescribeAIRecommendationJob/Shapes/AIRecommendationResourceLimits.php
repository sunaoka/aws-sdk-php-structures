<?php

namespace Sunaoka\Aws\Structures\SageMaker\DescribeAIRecommendationJob\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<AIRecommendationAcceleratorLimit>|null $AcceleratorLimits
 */
class AIRecommendationResourceLimits extends Shape
{
    /**
     * @param array{AcceleratorLimits?: list<AIRecommendationAcceleratorLimit>|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
