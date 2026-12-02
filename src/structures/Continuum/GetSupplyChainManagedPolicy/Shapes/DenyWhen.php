<?php

namespace Sunaoka\Aws\Structures\Continuum\GetSupplyChainManagedPolicy\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<Condition> $allOf
 */
class DenyWhen extends Shape
{
    /**
     * @param array{allOf: list<Condition>} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
