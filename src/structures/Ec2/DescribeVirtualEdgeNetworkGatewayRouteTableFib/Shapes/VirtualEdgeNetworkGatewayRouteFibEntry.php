<?php

namespace Sunaoka\Aws\Structures\Ec2\DescribeVirtualEdgeNetworkGatewayRouteTableFib\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $Ipv4DestinationCidrBlock
 * @property string|null $Ipv6DestinationCidrBlock
 * @property 'blackhole'|'internet'|'subnet'|null $TargetType
 * @property list<VirtualEdgeNetworkGatewayRouteTarget>|null $Targets
 * @property int|null $Mtu
 */
class VirtualEdgeNetworkGatewayRouteFibEntry extends Shape
{
    /**
     * @param array{
     *     Ipv4DestinationCidrBlock?: string|null,
     *     Ipv6DestinationCidrBlock?: string|null,
     *     TargetType?: 'blackhole'|'internet'|'subnet'|null,
     *     Targets?: list<VirtualEdgeNetworkGatewayRouteTarget>|null,
     *     Mtu?: int|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
