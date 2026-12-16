<?php

namespace Sunaoka\Aws\Structures\MarketplaceDiscovery\BatchGetProduct\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $locale
 * @property string $productId
 */
class BatchGetProductRequestEntry extends Shape
{
    /**
     * @param array{
     *     locale?: string|null,
     *     productId: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
