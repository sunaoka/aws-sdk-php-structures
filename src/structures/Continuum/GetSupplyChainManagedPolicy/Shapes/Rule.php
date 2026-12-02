<?php

namespace Sunaoka\Aws\Structures\Continuum\GetSupplyChainManagedPolicy\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $ruleId
 * @property 'AUDIT'|'ENFORCE' $enforcementMode
 * @property DenyWhen $denyWhen
 */
class Rule extends Shape
{
    /**
     * @param array{
     *     ruleId: string,
     *     enforcementMode: 'AUDIT'|'ENFORCE',
     *     denyWhen: DenyWhen
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
