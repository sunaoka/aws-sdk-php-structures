<?php

namespace Sunaoka\Aws\Structures\Budgets\DescribeBudgetSpendForPrincipal\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $BudgetName
 * @property Spend|null $BudgetLimit
 * @property TimePeriod|null $TimePeriod
 * @property Spend|null $Spend
 * @property 'WITHIN_LIMIT'|'LIMIT_REACHED'|null $LimitStatus
 * @property \Aws\Api\DateTimeResult|null $LastUsageTime
 * @property list<BudgetLimitDimension>|null $BudgetLimitDimensions
 * @property \Aws\Api\DateTimeResult|null $LastUpdatedTime
 * @property list<string>|null $Keys
 */
class PerBudgetSpendItem extends Shape
{
    /**
     * @param array{
     *     BudgetName?: string|null,
     *     BudgetLimit?: Spend|null,
     *     TimePeriod?: TimePeriod|null,
     *     Spend?: Spend|null,
     *     LimitStatus?: 'WITHIN_LIMIT'|'LIMIT_REACHED'|null,
     *     LastUsageTime?: \Aws\Api\DateTimeResult|null,
     *     BudgetLimitDimensions?: list<BudgetLimitDimension>|null,
     *     LastUpdatedTime?: \Aws\Api\DateTimeResult|null,
     *     Keys?: list<string>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
