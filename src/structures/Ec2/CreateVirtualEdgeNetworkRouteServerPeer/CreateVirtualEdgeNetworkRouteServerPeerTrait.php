<?php

namespace Sunaoka\Aws\Structures\Ec2\CreateVirtualEdgeNetworkRouteServerPeer;

trait CreateVirtualEdgeNetworkRouteServerPeerTrait
{
    /**
     * @param CreateVirtualEdgeNetworkRouteServerPeerRequest $args
     * @return CreateVirtualEdgeNetworkRouteServerPeerResponse
     */
    public function createVirtualEdgeNetworkRouteServerPeer(CreateVirtualEdgeNetworkRouteServerPeerRequest $args)
    {
        $result = parent::createVirtualEdgeNetworkRouteServerPeer($args->toArray());
        return new CreateVirtualEdgeNetworkRouteServerPeerResponse($result->toArray());
    }
}
