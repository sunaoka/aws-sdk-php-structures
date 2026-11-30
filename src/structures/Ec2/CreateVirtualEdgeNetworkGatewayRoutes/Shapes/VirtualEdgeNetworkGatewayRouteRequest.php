<?php

namespace Sunaoka\Aws\Structures\Ec2\CreateVirtualEdgeNetworkGatewayRoutes\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $Ipv4DestinationCidrBlock
 * @property string|null $Ipv6DestinationCidrBlock
 * @property 'blackhole'|'internet'|'subnet'|null $TargetType
 * @property list<VirtualEdgeNetworkGatewayRouteTargetRequest>|null $Targets
 * @property list<'internet'|'aws-global-network'>|null $ReachabilityScopes
 * @property int|null $RoutePreference
 */
class VirtualEdgeNetworkGatewayRouteRequest extends Shape
{
    /**
     * @param array{
     *     Ipv4DestinationCidrBlock?: string|null,
     *     Ipv6DestinationCidrBlock?: string|null,
     *     TargetType?: 'blackhole'|'internet'|'subnet'|null,
     *     Targets?: list<VirtualEdgeNetworkGatewayRouteTargetRequest>|null,
     *     ReachabilityScopes?: list<'internet'|'aws-global-network'>|null,
     *     RoutePreference?: int|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
