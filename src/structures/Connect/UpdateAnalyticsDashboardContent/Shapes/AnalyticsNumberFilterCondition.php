<?php

namespace Sunaoka\Aws\Structures\Connect\UpdateAnalyticsDashboardContent\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Key
 * @property 'LESSER'|'LESSER_OR_EQUAL'|'GREATER'|'GREATER_OR_EQUAL'|'BETWEEN'|'EQUAL' $Comparison
 * @property list<double> $Values
 * @property string|null $FilterKeyType
 * @property 'SECONDS'|'MINUTES'|'HOURS'|'DAYS'|null $Unit
 */
class AnalyticsNumberFilterCondition extends Shape
{
    /**
     * @param array{
     *     Key: string,
     *     Comparison: 'LESSER'|'LESSER_OR_EQUAL'|'GREATER'|'GREATER_OR_EQUAL'|'BETWEEN'|'EQUAL',
     *     Values: list<double>,
     *     FilterKeyType?: string|null,
     *     Unit?: 'SECONDS'|'MINUTES'|'HOURS'|'DAYS'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
