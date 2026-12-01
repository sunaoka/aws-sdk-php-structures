<?php

namespace Sunaoka\Aws\Structures\CustomerProfiles\UpdateEventTrigger\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<IntentFilterCondition> $Conditions
 * @property 'ANY'|'ALL'|'NONE' $LogicalOperator
 */
class IntentFilterGroup extends Shape
{
    /**
     * @param array{
     *     Conditions: list<IntentFilterCondition>,
     *     LogicalOperator: 'ANY'|'ALL'|'NONE'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
