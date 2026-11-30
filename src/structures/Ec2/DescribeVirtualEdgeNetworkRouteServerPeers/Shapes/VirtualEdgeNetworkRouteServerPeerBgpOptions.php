<?php

namespace Sunaoka\Aws\Structures\Ec2\DescribeVirtualEdgeNetworkRouteServerPeers\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int|null $PeerAsn
 * @property 'bgp-keepalive'|'bfd'|null $PeerLivenessDetection
 * @property VirtualEdgeNetworkRouteServerPeerBfdConfiguration|null $BfdConfiguration
 */
class VirtualEdgeNetworkRouteServerPeerBgpOptions extends Shape
{
    /**
     * @param array{
     *     PeerAsn?: int|null,
     *     PeerLivenessDetection?: 'bgp-keepalive'|'bfd'|null,
     *     BfdConfiguration?: VirtualEdgeNetworkRouteServerPeerBfdConfiguration|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
