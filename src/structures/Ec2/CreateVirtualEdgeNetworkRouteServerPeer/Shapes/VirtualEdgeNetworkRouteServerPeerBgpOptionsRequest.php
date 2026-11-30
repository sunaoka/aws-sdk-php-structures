<?php

namespace Sunaoka\Aws\Structures\Ec2\CreateVirtualEdgeNetworkRouteServerPeer\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int $PeerAsn
 * @property 'bgp-keepalive'|'bfd'|null $PeerLivenessDetection
 * @property VirtualEdgeNetworkRouteServerPeerBfdConfigurationRequest|null $BfdConfiguration
 */
class VirtualEdgeNetworkRouteServerPeerBgpOptionsRequest extends Shape
{
    /**
     * @param array{
     *     PeerAsn: int,
     *     PeerLivenessDetection?: 'bgp-keepalive'|'bfd'|null,
     *     BfdConfiguration?: VirtualEdgeNetworkRouteServerPeerBfdConfigurationRequest|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
