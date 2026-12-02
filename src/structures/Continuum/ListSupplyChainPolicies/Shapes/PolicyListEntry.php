<?php

namespace Sunaoka\Aws\Structures\Continuum\ListSupplyChainPolicies\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property PolicySummary|null $policy
 * @property ManagedPolicySummary|null $managedPolicy
 */
class PolicyListEntry extends Shape
{
    /**
     * @param array{
     *     policy?: PolicySummary|null,
     *     managedPolicy?: ManagedPolicySummary|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
