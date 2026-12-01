<?php

namespace Sunaoka\Aws\Structures\SageMaker\CreateLeaderboard\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $CriterionName
 * @property list<string> $MetricNames
 */
class LeaderboardRequiredMetric extends Shape
{
    /**
     * @param array{
     *     CriterionName: string,
     *     MetricNames: list<string>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
