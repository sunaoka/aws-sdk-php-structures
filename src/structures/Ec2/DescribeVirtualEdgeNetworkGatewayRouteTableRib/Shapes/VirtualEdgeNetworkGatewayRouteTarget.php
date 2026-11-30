<?php

namespace Sunaoka\Aws\Structures\Ec2\DescribeVirtualEdgeNetworkGatewayRouteTableRib\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $SecondarySubnetId
 * @property string|null $SecondaryInterfaceId
 * @property string|null $Ipv4Address
 * @property string|null $Ipv6Address
 * @property int|null $Weight
 */
class VirtualEdgeNetworkGatewayRouteTarget extends Shape
{
    /**
     * @param array{
     *     SecondarySubnetId?: string|null,
     *     SecondaryInterfaceId?: string|null,
     *     Ipv4Address?: string|null,
     *     Ipv6Address?: string|null,
     *     Weight?: int|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
