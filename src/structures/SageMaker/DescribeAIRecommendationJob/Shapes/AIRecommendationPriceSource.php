<?php

namespace Sunaoka\Aws\Structures\SageMaker\DescribeAIRecommendationJob\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $ServiceCode
 * @property list<AIRecommendationPriceFilter> $Filters
 */
class AIRecommendationPriceSource extends Shape
{
    /**
     * @param array{
     *     ServiceCode: string,
     *     Filters: list<AIRecommendationPriceFilter>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
