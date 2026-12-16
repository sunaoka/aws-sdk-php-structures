<?php

namespace Sunaoka\Aws\Structures\MarketplaceDiscovery\BatchGetOffer\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $locale
 * @property string $offerId
 */
class BatchGetOfferRequestEntry extends Shape
{
    /**
     * @param array{
     *     locale?: string|null,
     *     offerId: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
