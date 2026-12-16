<?php

namespace Sunaoka\Aws\Structures\CODA\ListCapabilityGrants\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'EQUALS'|'CONTAINS' $Comparison
 * @property 'ACTIVE'|'FAILED'|'INACTIVE'|'REVOKED'|'SUSPENDED'|null $Value
 */
class GrantStatusFilter extends Shape
{
    /**
     * @param array{
     *     Comparison: 'EQUALS'|'CONTAINS',
     *     Value?: 'ACTIVE'|'FAILED'|'INACTIVE'|'REVOKED'|'SUSPENDED'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
