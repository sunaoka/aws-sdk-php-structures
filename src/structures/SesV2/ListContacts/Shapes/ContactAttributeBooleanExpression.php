<?php

namespace Sunaoka\Aws\Structures\SesV2\ListContacts\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $AttributeName
 * @property 'IS_TRUE'|'IS_FALSE' $Operator
 */
class ContactAttributeBooleanExpression extends Shape
{
    /**
     * @param array{
     *     AttributeName: string,
     *     Operator: 'IS_TRUE'|'IS_FALSE'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
