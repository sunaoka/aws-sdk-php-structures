<?php

namespace Sunaoka\Aws\Structures\MarketplaceDiscovery\ListFulfillmentOptions\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<'X402'> $paymentProtocols
 * @property ApiPublicKeySource $publicKeySource
 */
class ApiAgenticCommerceConfiguration extends Shape
{
    /**
     * @param array{
     *     paymentProtocols: list<'X402'>,
     *     publicKeySource: ApiPublicKeySource
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
