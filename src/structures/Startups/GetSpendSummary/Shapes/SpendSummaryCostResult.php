<?php

namespace Sunaoka\Aws\Structures\Startups\GetSpendSummary\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $lastMonth
 * @property string $lastThirtyDayAverage
 * @property array<string, string> $lastThirtyDayServiceBreakdown
 * @property string $monthToDate
 * @property list<SpendSummaryCostBreakdownEntry> $weeklyBreakdown
 */
class SpendSummaryCostResult extends Shape
{
    /**
     * @param array{
     *     lastMonth: string,
     *     lastThirtyDayAverage: string,
     *     lastThirtyDayServiceBreakdown: array<string, string>,
     *     monthToDate: string,
     *     weeklyBreakdown: list<SpendSummaryCostBreakdownEntry>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
