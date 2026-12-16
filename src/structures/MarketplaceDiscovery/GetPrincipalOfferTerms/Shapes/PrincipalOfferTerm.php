<?php

namespace Sunaoka\Aws\Structures\MarketplaceDiscovery\GetPrincipalOfferTerms\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property DiscountPricingTerm|null $discountPricingTerm
 * @property ValidityTerm|null $validityTerm
 * @property LegalTerm|null $legalTerm
 */
class PrincipalOfferTerm extends Shape
{
    /**
     * @param array{
     *     discountPricingTerm?: DiscountPricingTerm|null,
     *     validityTerm?: ValidityTerm|null,
     *     legalTerm?: LegalTerm|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
