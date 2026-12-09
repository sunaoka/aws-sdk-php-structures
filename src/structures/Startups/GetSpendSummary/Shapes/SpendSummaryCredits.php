<?php

namespace Sunaoka\Aws\Structures\Startups\GetSpendSummary\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property SpendSummaryCreditsResult|null $result
 * @property SpendSummaryError|null $error
 */
class SpendSummaryCredits extends Shape
{
    /**
     * @param array{
     *     result?: SpendSummaryCreditsResult|null,
     *     error?: SpendSummaryError|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
