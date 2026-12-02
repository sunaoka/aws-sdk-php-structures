<?php

namespace Sunaoka\Aws\Structures\Continuum\ListSupplyChainPolicies\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $id
 * @property 'CUSTOMER_MANAGED'|'SERVICE_MANAGED' $policyType
 * @property string $arn
 * @property string $name
 * @property \Aws\Api\DateTimeResult $createdAt
 * @property \Aws\Api\DateTimeResult $updatedAt
 */
class PolicySummary extends Shape
{
    /**
     * @param array{
     *     id: string,
     *     policyType: 'CUSTOMER_MANAGED'|'SERVICE_MANAGED',
     *     arn: string,
     *     name: string,
     *     createdAt: \Aws\Api\DateTimeResult,
     *     updatedAt: \Aws\Api\DateTimeResult
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
