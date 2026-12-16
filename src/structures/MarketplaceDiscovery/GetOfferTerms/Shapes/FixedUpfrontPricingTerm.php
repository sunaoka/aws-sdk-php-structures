<?php

namespace Sunaoka\Aws\Structures\MarketplaceDiscovery\GetOfferTerms\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $id
 * @property 'ByolPricingTerm'|'ConfigurableUpfrontPricingTerm'|'FixedUpfrontPricingTerm'|'UsageBasedPricingTerm'|'FreeTrialPricingTerm'|'LegalTerm'|'PaymentScheduleTerm'|'RecurringPaymentTerm'|'RenewalTerm'|'SupportTerm'|'ValidityTerm'|'VariablePaymentTerm'|'NetPaymentTerm'|'DiscountPricingTerm'|'CommitmentTerm' $type
 * @property string $currencyCode
 * @property string|null $duration
 * @property string $price
 * @property list<GrantItem> $grants
 */
class FixedUpfrontPricingTerm extends Shape
{
    /**
     * @param array{
     *     id: string,
     *     type: 'ByolPricingTerm'|'ConfigurableUpfrontPricingTerm'|'FixedUpfrontPricingTerm'|'UsageBasedPricingTerm'|'FreeTrialPricingTerm'|'LegalTerm'|'PaymentScheduleTerm'|'RecurringPaymentTerm'|'RenewalTerm'|'SupportTerm'|'ValidityTerm'|'VariablePaymentTerm'|'NetPaymentTerm'|'DiscountPricingTerm'|'CommitmentTerm',
     *     currencyCode: string,
     *     duration?: string|null,
     *     price: string,
     *     grants: list<GrantItem>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
