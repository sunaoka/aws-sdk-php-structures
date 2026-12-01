<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\UpdateAccessControl\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Key
 * @property 'EQUALS'|'CONTAINS'|'BEGINS_WITH'|'ENDS_WITH'|null $Operator
 * @property string $Value
 */
class AccessRuleCondition extends Shape
{
    /**
     * @param array{
     *     Key: string,
     *     Operator?: 'EQUALS'|'CONTAINS'|'BEGINS_WITH'|'ENDS_WITH'|null,
     *     Value: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
