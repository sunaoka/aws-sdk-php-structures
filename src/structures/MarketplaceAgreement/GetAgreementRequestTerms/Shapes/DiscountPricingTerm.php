<?php

namespace Sunaoka\Aws\Structures\MarketplaceAgreement\GetAgreementRequestTerms\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $type
 * @property string|null $id
 * @property list<DiscountRule>|null $discounts
 */
class DiscountPricingTerm extends Shape
{
    /**
     * @param array{
     *     type: string,
     *     id?: string|null,
     *     discounts?: list<DiscountRule>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
