<?php

namespace Sunaoka\Aws\Structures\Budgets\DescribeBudgets\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int<0, max>|null $PrincipalsWithSpend
 * @property int<0, max>|null $LimitsReached
 * @property Spend|null $TotalSpend
 * @property \Aws\Api\DateTimeResult|null $LastUpdatedTime
 */
class SpendSummary extends Shape
{
    /**
     * @param array{
     *     PrincipalsWithSpend?: int<0, max>|null,
     *     LimitsReached?: int<0, max>|null,
     *     TotalSpend?: Spend|null,
     *     LastUpdatedTime?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
