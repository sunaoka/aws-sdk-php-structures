<?php

namespace Sunaoka\Aws\Structures\MarketplaceDiscovery\GetPrincipalOfferTerms\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<DiscountProduct> $products
 */
class DiscountAppliesTo extends Shape
{
    /**
     * @param array{products: list<DiscountProduct>} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
