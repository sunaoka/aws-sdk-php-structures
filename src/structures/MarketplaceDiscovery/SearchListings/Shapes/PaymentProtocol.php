<?php

namespace Sunaoka\Aws\Structures\MarketplaceDiscovery\SearchListings\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'X402' $paymentProtocolType
 * @property string $displayName
 */
class PaymentProtocol extends Shape
{
    /**
     * @param array{
     *     paymentProtocolType: 'X402',
     *     displayName: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
