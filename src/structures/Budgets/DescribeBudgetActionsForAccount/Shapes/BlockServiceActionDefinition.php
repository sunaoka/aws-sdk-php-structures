<?php

namespace Sunaoka\Aws\Structures\Budgets\DescribeBudgetActionsForAccount\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'BEDROCK' $Service
 */
class BlockServiceActionDefinition extends Shape
{
    /**
     * @param array{Service: 'BEDROCK'} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
