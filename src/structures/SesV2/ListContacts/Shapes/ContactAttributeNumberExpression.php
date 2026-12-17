<?php

namespace Sunaoka\Aws\Structures\SesV2\ListContacts\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $AttributeName
 * @property 'EQUALS'|'NOT_EQUALS'|'GREATER_THAN'|'GREATER_THAN_OR_EQUAL'|'LESS_THAN'|'LESS_THAN_OR_EQUAL' $Operator
 * @property list<double>|null $Values
 * @property double|null $Value
 */
class ContactAttributeNumberExpression extends Shape
{
    /**
     * @param array{
     *     AttributeName: string,
     *     Operator: 'EQUALS'|'NOT_EQUALS'|'GREATER_THAN'|'GREATER_THAN_OR_EQUAL'|'LESS_THAN'|'LESS_THAN_OR_EQUAL',
     *     Values?: list<double>|null,
     *     Value?: double|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
