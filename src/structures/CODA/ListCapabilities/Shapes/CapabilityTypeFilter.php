<?php

namespace Sunaoka\Aws\Structures\CODA\ListCapabilities\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'EQUALS'|'CONTAINS' $Comparison
 * @property 'DELEGATION_AND_ACCESS'|'DELEGATION_ONLY'|null $Value
 */
class CapabilityTypeFilter extends Shape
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
