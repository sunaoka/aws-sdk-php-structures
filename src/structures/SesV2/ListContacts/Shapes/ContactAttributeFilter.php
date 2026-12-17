<?php

namespace Sunaoka\Aws\Structures\SesV2\ListContacts\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'AND'|'OR' $LogicalOperator
 * @property list<ContactAttributeFilterGroup> $FilterGroups
 */
class ContactAttributeFilter extends Shape
{
    /**
     * @param array{
     *     LogicalOperator: 'AND'|'OR',
     *     FilterGroups: list<ContactAttributeFilterGroup>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
