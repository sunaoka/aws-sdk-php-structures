<?php

namespace Sunaoka\Aws\Structures\AppMonetization\ListSubscriptions\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $appId
 * @property string $userId
 * @property string|null $planId
 * @property \Aws\Api\DateTimeResult $effectiveAt
 * @property \Aws\Api\DateTimeResult $billingAnchorDate
 * @property 'MONTHLY'|'ANNUAL'|'ONE_TIME'|null $billingCycle
 */
class SubscriptionSummary extends Shape
{
    /**
     * @param array{
     *     appId: string,
     *     userId: string,
     *     planId?: string|null,
     *     effectiveAt: \Aws\Api\DateTimeResult,
     *     billingAnchorDate: \Aws\Api\DateTimeResult,
     *     billingCycle?: 'MONTHLY'|'ANNUAL'|'ONE_TIME'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
