<?php

namespace Sunaoka\Aws\Structures\SageMaker\ListCandidates\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $CriterionName
 * @property string $MetricName
 */
class LeaderboardSortMetric extends Shape
{
    /**
     * @param array{
     *     CriterionName: string,
     *     MetricName: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
