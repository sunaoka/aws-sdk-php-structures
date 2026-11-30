<?php

namespace Sunaoka\Aws\Structures\AppMonetization\UpdatePlan\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $name
 * @property string|null $description
 * @property 'MONTHLY'|'ANNUAL'|'ONE_TIME' $billingCycle
 * @property Price $subscriptionPrice
 * @property array<string, AppQuotaConfig>|null $includedQuotas
 * @property string|null $taxCode
 * @property PaymentFailurePolicy|null $paymentFailurePolicy
 */
class PlanDefinition extends Shape
{
    /**
     * @param array{
     *     name: string,
     *     description?: string|null,
     *     billingCycle: 'MONTHLY'|'ANNUAL'|'ONE_TIME',
     *     subscriptionPrice: Price,
     *     includedQuotas?: array<string, AppQuotaConfig>|null,
     *     taxCode?: string|null,
     *     paymentFailurePolicy?: PaymentFailurePolicy|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
