<?php

namespace Sunaoka\Aws\Structures\Ec2\DescribeVirtualEdgeNetworkRouteServerPeers\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $VirtualEdgeNetworkRouteServerPeerId
 * @property string|null $VirtualEdgeNetworkRouteServerPeerArn
 * @property string|null $SecondarySubnetId
 * @property string|null $OwnerId
 * @property string|null $AvailabilityZoneId
 * @property string|null $AvailabilityZone
 * @property int|null $AmazonSideAsn
 * @property string|null $Ipv4PeerAddressRange
 * @property string|null $Ipv6PeerAddressRange
 * @property VirtualEdgeNetworkRouteServerPeerBgpOptions|null $BgpOptions
 * @property 'create-in-progress'|'create-complete'|'create-failed'|'delete-in-progress'|'delete-complete'|'delete-failed'|null $State
 * @property string|null $StateReason
 * @property list<Tag>|null $Tags
 * @property 'endpoint-1'|'endpoint-2'|null $RouteServerEndpoint
 */
class VirtualEdgeNetworkRouteServerPeer extends Shape
{
    /**
     * @param array{
     *     VirtualEdgeNetworkRouteServerPeerId?: string|null,
     *     VirtualEdgeNetworkRouteServerPeerArn?: string|null,
     *     SecondarySubnetId?: string|null,
     *     OwnerId?: string|null,
     *     AvailabilityZoneId?: string|null,
     *     AvailabilityZone?: string|null,
     *     AmazonSideAsn?: int|null,
     *     Ipv4PeerAddressRange?: string|null,
     *     Ipv6PeerAddressRange?: string|null,
     *     BgpOptions?: VirtualEdgeNetworkRouteServerPeerBgpOptions|null,
     *     State?: 'create-in-progress'|'create-complete'|'create-failed'|'delete-in-progress'|'delete-complete'|'delete-failed'|null,
     *     StateReason?: string|null,
     *     Tags?: list<Tag>|null,
     *     RouteServerEndpoint?: 'endpoint-1'|'endpoint-2'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
