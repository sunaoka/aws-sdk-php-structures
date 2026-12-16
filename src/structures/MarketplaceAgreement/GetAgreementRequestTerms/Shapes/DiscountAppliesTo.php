<?php

namespace Sunaoka\Aws\Structures\MarketplaceAgreement\GetAgreementRequestTerms\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<DiscountProduct>|null $products
 */
class DiscountAppliesTo extends Shape
{
    /**
     * @param array{products?: list<DiscountProduct>|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
