<?php

namespace Sunaoka\Aws\Structures\MarketplaceAgreement\GetAgreementRequestTerms\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property DiscountAppliesTo $appliesTo
 * @property list<DimensionDiscount> $dimensionDiscounts
 * @property 'Enabled'|'Disabled' $priceProtection
 */
class DiscountRule extends Shape
{
    /**
     * @param array{
     *     appliesTo: DiscountAppliesTo,
     *     dimensionDiscounts: list<DimensionDiscount>,
     *     priceProtection: 'Enabled'|'Disabled'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
