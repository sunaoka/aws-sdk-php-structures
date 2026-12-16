<?php

namespace Sunaoka\Aws\Structures\MarketplaceDiscovery\GetPrincipalOfferTerms\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $id
 * @property string $productName
 */
class DiscountProduct extends Shape
{
    /**
     * @param array{
     *     id: string,
     *     productName: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
