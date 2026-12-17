<?php

namespace Sunaoka\Aws\Structures\SesV2\ListContacts\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $AttributeName
 * @property 'BEFORE'|'AFTER' $Operator
 * @property \Aws\Api\DateTimeResult $Value
 */
class ContactAttributeDateExpression extends Shape
{
    /**
     * @param array{
     *     AttributeName: string,
     *     Operator: 'BEFORE'|'AFTER',
     *     Value: \Aws\Api\DateTimeResult
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
