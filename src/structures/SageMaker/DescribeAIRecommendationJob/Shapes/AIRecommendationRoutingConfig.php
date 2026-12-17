<?php

namespace Sunaoka\Aws\Structures\SageMaker\DescribeAIRecommendationJob\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'LEAST_OUTSTANDING_REQUESTS'|'RANDOM' $RoutingStrategy
 */
class AIRecommendationRoutingConfig extends Shape
{
    /**
     * @param array{RoutingStrategy: 'LEAST_OUTSTANDING_REQUESTS'|'RANDOM'} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
