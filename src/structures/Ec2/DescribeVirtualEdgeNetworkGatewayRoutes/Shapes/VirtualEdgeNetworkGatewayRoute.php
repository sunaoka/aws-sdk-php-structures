<?php

namespace Sunaoka\Aws\Structures\Ec2\DescribeVirtualEdgeNetworkGatewayRoutes\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $VirtualEdgeNetworkGatewayRouteTableId
 * @property string|null $Ipv4DestinationCidrBlock
 * @property string|null $Ipv6DestinationCidrBlock
 * @property 'blackhole'|'internet'|'subnet'|null $TargetType
 * @property list<VirtualEdgeNetworkGatewayRouteTarget>|null $Targets
 * @property list<'internet'|'aws-global-network'>|null $ReachabilityScopes
 * @property int|null $RoutePreference
 * @property int|null $Mtu
 * @property string|null $OwnerId
 */
class VirtualEdgeNetworkGatewayRoute extends Shape
{
    /**
     * @param array{
     *     VirtualEdgeNetworkGatewayRouteTableId?: string|null,
     *     Ipv4DestinationCidrBlock?: string|null,
     *     Ipv6DestinationCidrBlock?: string|null,
     *     TargetType?: 'blackhole'|'internet'|'subnet'|null,
     *     Targets?: list<VirtualEdgeNetworkGatewayRouteTarget>|null,
     *     ReachabilityScopes?: list<'internet'|'aws-global-network'>|null,
     *     RoutePreference?: int|null,
     *     Mtu?: int|null,
     *     OwnerId?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
