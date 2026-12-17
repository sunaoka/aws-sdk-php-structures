<?php

namespace Sunaoka\Aws\Structures\SesV2\ListContacts\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $AttributeName
 * @property 'EXISTS'|'NOT_EXISTS' $Operator
 */
class ContactAttributeExistenceExpression extends Shape
{
    /**
     * @param array{
     *     AttributeName: string,
     *     Operator: 'EXISTS'|'NOT_EXISTS'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
