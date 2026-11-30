<?php

namespace Sunaoka\Aws\Structures\Acm\SearchInventory\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Value
 * @property 'EQUALS'|'IN_DOMAIN'|'CONTAINS' $Match
 */
class DomainPredicate extends Shape
{
    /**
     * @param array{
     *     Value: string,
     *     Match: 'EQUALS'|'IN_DOMAIN'|'CONTAINS'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
