<?php

namespace Sunaoka\Aws\Structures\Budgets\DescribeBudgetSpendForPrincipal\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'DIMENSION' $Type
 * @property string $Key
 */
class BudgetLimitDimension extends Shape
{
    /**
     * @param array{
     *     Type: 'DIMENSION',
     *     Key: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
