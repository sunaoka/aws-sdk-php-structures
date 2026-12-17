<?php

namespace Sunaoka\Aws\Structures\SesV2\ListContacts\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $AttributeName
 * @property 'EQUALS'|'NOT_EQUALS'|'CONTAINS'|'NOT_CONTAINS' $Operator
 * @property list<string> $Values
 */
class ContactAttributeStringExpression extends Shape
{
    /**
     * @param array{
     *     AttributeName: string,
     *     Operator: 'EQUALS'|'NOT_EQUALS'|'CONTAINS'|'NOT_CONTAINS',
     *     Values: list<string>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
