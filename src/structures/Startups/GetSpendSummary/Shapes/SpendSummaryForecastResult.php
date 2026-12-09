<?php

namespace Sunaoka\Aws\Structures\Startups\GetSpendSummary\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $currentMonth
 * @property string $nextMonth
 */
class SpendSummaryForecastResult extends Shape
{
    /**
     * @param array{
     *     currentMonth: string,
     *     nextMonth: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
