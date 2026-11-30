<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetEntitlementDecision\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'CAPABILITY'|'USAGE'|'SYSTEM' $category
 * @property 'ALLOWED'|'WITHIN_QUOTA'|'NO_QUOTA_RESTRICTION'|'OVERAGE_ACCRUING'|'SERVICE_DEGRADED'|'PAYMENT_PAST_DUE'|'COVERED_BY_PURCHASED_UNITS'|'NO_SUBSCRIPTION'|'SUBSCRIPTION_INACTIVE'|'CAPABILITY_NOT_INCLUDED'|'QUOTA_EXCEEDED'|'SUBSCRIPTION_SUSPENDED'|'OUT_OF_UNITS' $code
 */
class EntitlementReason extends Shape
{
    /**
     * @param array{
     *     category: 'CAPABILITY'|'USAGE'|'SYSTEM',
     *     code: 'ALLOWED'|'WITHIN_QUOTA'|'NO_QUOTA_RESTRICTION'|'OVERAGE_ACCRUING'|'SERVICE_DEGRADED'|'PAYMENT_PAST_DUE'|'COVERED_BY_PURCHASED_UNITS'|'NO_SUBSCRIPTION'|'SUBSCRIPTION_INACTIVE'|'CAPABILITY_NOT_INCLUDED'|'QUOTA_EXCEEDED'|'SUBSCRIPTION_SUSPENDED'|'OUT_OF_UNITS'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
