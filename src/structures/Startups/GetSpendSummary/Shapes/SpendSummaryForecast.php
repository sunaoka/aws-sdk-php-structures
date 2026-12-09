<?php

namespace Sunaoka\Aws\Structures\Startups\GetSpendSummary\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property SpendSummaryForecastResult|null $result
 * @property SpendSummaryError|null $error
 */
class SpendSummaryForecast extends Shape
{
    /**
     * @param array{
     *     result?: SpendSummaryForecastResult|null,
     *     error?: SpendSummaryError|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
