<?php

namespace Sunaoka\Aws\Structures\MarketplaceDiscovery\ListFulfillmentOptions\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $fulfillmentUrl
 */
class ApiRegistrationWithSellerConfiguration extends Shape
{
    /**
     * @param array{fulfillmentUrl: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
