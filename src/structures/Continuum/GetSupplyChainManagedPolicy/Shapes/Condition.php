<?php

namespace Sunaoka\Aws\Structures\Continuum\GetSupplyChainManagedPolicy\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'PACKAGE_IDENTITY'|'INSPECTOR_SEVERITY'|'KEV'|'MALICIOUS' $signal
 * @property 'MATCHES'|'AT_LEAST'|'EQUALS'|'NOT_EQUALS'|'IN'|'PRESENT' $operator
 * @property ConditionValue|null $value
 */
class Condition extends Shape
{
    /**
     * @param array{
     *     signal: 'PACKAGE_IDENTITY'|'INSPECTOR_SEVERITY'|'KEV'|'MALICIOUS',
     *     operator: 'MATCHES'|'AT_LEAST'|'EQUALS'|'NOT_EQUALS'|'IN'|'PRESENT',
     *     value?: ConditionValue|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
