<?php

namespace Sunaoka\Aws\Structures\Continuum\GetSupplyChainManagedPolicy\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property PackageIdentity|null $packageIdentity
 * @property 'LOW'|'MEDIUM'|'HIGH'|'CRITICAL'|'UNTRIAGED'|null $severity
 * @property string|null $stringValue
 * @property list<string>|null $stringSet
 */
class ConditionValue extends Shape
{
    /**
     * @param array{
     *     packageIdentity?: PackageIdentity|null,
     *     severity?: 'LOW'|'MEDIUM'|'HIGH'|'CRITICAL'|'UNTRIAGED'|null,
     *     stringValue?: string|null,
     *     stringSet?: list<string>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
