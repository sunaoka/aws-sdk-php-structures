<?php

namespace Sunaoka\Aws\Structures\SesV2\ListContacts\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'AND'|'OR' $LogicalOperator
 * @property list<ContactAttributeExpression> $Expressions
 */
class ContactAttributeFilterGroup extends Shape
{
    /**
     * @param array{
     *     LogicalOperator: 'AND'|'OR',
     *     Expressions: list<ContactAttributeExpression>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
