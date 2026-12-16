<?php

namespace Sunaoka\Aws\Structures\CODA\ListDelegations\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'EQUALS'|'CONTAINS' $Comparison
 * @property 'REQUESTED'|'REJECTED'|'CANCELLED'|'ACCEPTED'|'REQUEST_EXPIRED'|'EXPIRED'|'REVOKED'|'SUSPENDED'|null $Value
 */
class DelegationStatusFilter extends Shape
{
    /**
     * @param array{
     *     Comparison: 'EQUALS'|'CONTAINS',
     *     Value?: 'REQUESTED'|'REJECTED'|'CANCELLED'|'ACCEPTED'|'REQUEST_EXPIRED'|'EXPIRED'|'REVOKED'|'SUSPENDED'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
