<?php

namespace Sunaoka\Aws\Structures\Budgets\DescribeBudgetSpend\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<string>|null $Keys
 * @property Spend|null $Spend
 * @property 'WITHIN_LIMIT'|'LIMIT_REACHED'|null $LimitStatus
 * @property \Aws\Api\DateTimeResult|null $LastUsageTime
 */
class SpendGroup extends Shape
{
    /**
     * @param array{
     *     Keys?: list<string>|null,
     *     Spend?: Spend|null,
     *     LimitStatus?: 'WITHIN_LIMIT'|'LIMIT_REACHED'|null,
     *     LastUsageTime?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
