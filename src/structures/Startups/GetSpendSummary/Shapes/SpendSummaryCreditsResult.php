<?php

namespace Sunaoka\Aws\Structures\Startups\GetSpendSummary\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $balance
 * @property string|null $estimatedExhaustionDate
 */
class SpendSummaryCreditsResult extends Shape
{
    /**
     * @param array{
     *     balance: string,
     *     estimatedExhaustionDate?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
