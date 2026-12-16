<?php

namespace Sunaoka\Aws\Structures\MarketplaceAgreement\GetAgreementRequestTerms\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $dimensionKey
 * @property string|null $discountPercentage
 */
class DimensionDiscount extends Shape
{
    /**
     * @param array{
     *     dimensionKey?: string|null,
     *     discountPercentage?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
