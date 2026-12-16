<?php

namespace Sunaoka\Aws\Structures\MarketplaceDiscovery\ListFulfillmentOptions\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property ApiRegistrationWithSellerConfiguration|null $registrationWithSeller
 * @property ApiAgenticCommerceConfiguration|null $agenticCommerce
 */
class ApiAccessConfiguration extends Shape
{
    /**
     * @param array{
     *     registrationWithSeller?: ApiRegistrationWithSellerConfiguration|null,
     *     agenticCommerce?: ApiAgenticCommerceConfiguration|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
