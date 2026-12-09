<?php

namespace Sunaoka\Aws\Structures\Startups\GetSpendSummary\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property SpendSummaryCostResult|null $result
 * @property SpendSummaryError|null $error
 */
class SpendSummaryCost extends Shape
{
    /**
     * @param array{
     *     result?: SpendSummaryCostResult|null,
     *     error?: SpendSummaryError|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
