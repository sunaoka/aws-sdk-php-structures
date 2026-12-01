<?php

namespace Sunaoka\Aws\Structures\CustomerProfiles\CreateEventTrigger\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property Intent $Intent
 * @property 'INCLUSIVE'|'EXCLUSIVE'|'CONTAINS'|'GREATER_THAN'|'LESS_THAN'|'GREATER_THAN_OR_EQUAL'|'LESS_THAN_OR_EQUAL'|'EQUAL' $ComparisonOperator
 * @property list<string> $Values
 */
class IntentFilterCondition extends Shape
{
    /**
     * @param array{
     *     Intent: Intent,
     *     ComparisonOperator: 'INCLUSIVE'|'EXCLUSIVE'|'CONTAINS'|'GREATER_THAN'|'LESS_THAN'|'GREATER_THAN_OR_EQUAL'|'LESS_THAN_OR_EQUAL'|'EQUAL',
     *     Values: list<string>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
