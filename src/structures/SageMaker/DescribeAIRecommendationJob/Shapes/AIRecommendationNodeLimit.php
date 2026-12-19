<?php

namespace Sunaoka\Aws\Structures\SageMaker\DescribeAIRecommendationJob\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property AIRecommendationNodeSelector $Selector
 * @property int<1, max> $MaxNodes
 */
class AIRecommendationNodeLimit extends Shape
{
    /**
     * @param array{
     *     Selector: AIRecommendationNodeSelector,
     *     MaxNodes: int<1, max>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
