<?php

namespace Sunaoka\Aws\Structures\CODA\ListCapabilityGrants\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'EQUALS'|'CONTAINS' $Comparison
 * @property 'DELEGATION_AND_ACCESS'|'DELEGATION_ONLY'|null $Value
 */
class GrantTypeFilter extends Shape
{
    /**
     * @param array{
     *     Comparison: 'EQUALS'|'CONTAINS',
     *     Value?: 'DELEGATION_AND_ACCESS'|'DELEGATION_ONLY'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
