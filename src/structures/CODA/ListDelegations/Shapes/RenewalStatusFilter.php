<?php

namespace Sunaoka\Aws\Structures\CODA\ListDelegations\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'EQUALS'|'CONTAINS' $Comparison
 * @property 'PENDING_RENEWAL'|'RENEWED'|'RENEWAL_REJECTED'|'RENEWAL_REQUEST_EXPIRED'|null $Value
 */
class RenewalStatusFilter extends Shape
{
    /**
     * @param array{
     *     Comparison: 'EQUALS'|'CONTAINS',
     *     Value?: 'PENDING_RENEWAL'|'RENEWED'|'RENEWAL_REJECTED'|'RENEWAL_REQUEST_EXPIRED'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
