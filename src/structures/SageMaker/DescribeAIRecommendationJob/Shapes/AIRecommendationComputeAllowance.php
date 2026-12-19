<?php

namespace Sunaoka\Aws\Structures\SageMaker\DescribeAIRecommendationJob\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<AIRecommendationNodeLimit> $NodeLimits
 */
class AIRecommendationComputeAllowance extends Shape
{
    /**
     * @param array{NodeLimits: list<AIRecommendationNodeLimit>} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
