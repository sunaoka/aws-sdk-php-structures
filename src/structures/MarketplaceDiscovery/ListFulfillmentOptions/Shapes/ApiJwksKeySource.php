<?php

namespace Sunaoka\Aws\Structures\MarketplaceDiscovery\ListFulfillmentOptions\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $jwksUri
 */
class ApiJwksKeySource extends Shape
{
    /**
     * @param array{jwksUri: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
