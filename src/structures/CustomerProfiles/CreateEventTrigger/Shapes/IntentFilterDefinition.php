<?php

namespace Sunaoka\Aws\Structures\CustomerProfiles\CreateEventTrigger\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<IntentFilterGroup> $Groups
 * @property 'ANY'|'ALL'|'NONE' $LogicalOperator
 */
class IntentFilterDefinition extends Shape
{
    /**
     * @param array{
     *     Groups: list<IntentFilterGroup>,
     *     LogicalOperator: 'ANY'|'ALL'|'NONE'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
