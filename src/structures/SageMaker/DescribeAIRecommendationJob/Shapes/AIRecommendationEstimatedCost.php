<?php

namespace Sunaoka\Aws\Structures\SageMaker\DescribeAIRecommendationJob\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property double $HourlyPrice
 * @property double $CostPerMillionTokens
 * @property 'USD' $Currency
 * @property AIRecommendationPriceSource $PriceSource
 */
class AIRecommendationEstimatedCost extends Shape
{
    /**
     * @param array{
     *     HourlyPrice: double,
     *     CostPerMillionTokens: double,
     *     Currency: 'USD',
     *     PriceSource: AIRecommendationPriceSource
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
