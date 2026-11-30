<?php

namespace Sunaoka\Aws\Structures\Ec2\DescribeVirtualEdgeNetworkGatewayRouteTableRib\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $Ipv4DestinationCidrBlock
 * @property string|null $Ipv6DestinationCidrBlock
 * @property 'blackhole'|'internet'|'subnet'|null $TargetType
 * @property list<VirtualEdgeNetworkGatewayRouteTarget>|null $Targets
 * @property 'local'|'aws-global-network'|'internet'|null $AnnouncementTarget
 * @property 'region'|'continental'|'global'|null $BorderScope
 * @property 'city'|null $InternetScope
 * @property int|null $PrependCount
 * @property int|null $RoutePreference
 * @property 'create-virtual-edge-network-gateway-route'|'route-server-peer-endpoint-1'|'route-server-peer-endpoint-2'|null $Origin
 * @property 'active'|'mismatch'|null $Status
 * @property int|null $AsPathLength
 * @property int|null $Med
 * @property int|null $LocalPref
 * @property int|null $Mtu
 * @property bool|null $Filtered
 * @property 'route-propagation-disabled'|'prefix-not-allowed'|'bogon-or-martian'|'prefix-length-exceeded'|'prefix-limit-exceeded'|'transit-violation'|'dampened'|'another-route-preferred'|'private-prefix-requires-community'|'invalid-prepend-value'|'invalid-scope-community-value'|'internal-error'|null $FilteredReason
 */
class VirtualEdgeNetworkGatewayRouteRibEntry extends Shape
{
    /**
     * @param array{
     *     Ipv4DestinationCidrBlock?: string|null,
     *     Ipv6DestinationCidrBlock?: string|null,
     *     TargetType?: 'blackhole'|'internet'|'subnet'|null,
     *     Targets?: list<VirtualEdgeNetworkGatewayRouteTarget>|null,
     *     AnnouncementTarget?: 'local'|'aws-global-network'|'internet'|null,
     *     BorderScope?: 'region'|'continental'|'global'|null,
     *     InternetScope?: 'city'|null,
     *     PrependCount?: int|null,
     *     RoutePreference?: int|null,
     *     Origin?: 'create-virtual-edge-network-gateway-route'|'route-server-peer-endpoint-1'|'route-server-peer-endpoint-2'|null,
     *     Status?: 'active'|'mismatch'|null,
     *     AsPathLength?: int|null,
     *     Med?: int|null,
     *     LocalPref?: int|null,
     *     Mtu?: int|null,
     *     Filtered?: bool|null,
     *     FilteredReason?: 'route-propagation-disabled'|'prefix-not-allowed'|'bogon-or-martian'|'prefix-length-exceeded'|'prefix-limit-exceeded'|'transit-violation'|'dampened'|'another-route-preferred'|'private-prefix-requires-community'|'invalid-prepend-value'|'invalid-scope-community-value'|'internal-error'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
