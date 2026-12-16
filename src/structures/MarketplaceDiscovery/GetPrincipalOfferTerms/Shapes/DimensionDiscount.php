<?php

namespace Sunaoka\Aws\Structures\MarketplaceDiscovery\GetPrincipalOfferTerms\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $dimensionKey
 * @property string $displayName
 * @property string $discountPercentage
 */
class DimensionDiscount extends Shape
{
    /**
     * @param array{
     *     dimensionKey: string,
     *     displayName: string,
     *     discountPercentage: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
