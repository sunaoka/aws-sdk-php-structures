<?php

namespace Sunaoka\Aws\Structures\Continuum\ListSupplyChainPolicies\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $id
 * @property 'CUSTOMER_MANAGED'|'SERVICE_MANAGED' $policyType
 * @property string $arn
 * @property string $managedBy
 * @property string $name
 */
class ManagedPolicySummary extends Shape
{
    /**
     * @param array{
     *     id: string,
     *     policyType: 'CUSTOMER_MANAGED'|'SERVICE_MANAGED',
     *     arn: string,
     *     managedBy: string,
     *     name: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
