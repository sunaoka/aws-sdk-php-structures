<?php

namespace Sunaoka\Aws\Structures\Ec2\DeleteVirtualEdgeNetworkRouteServerPeer;

trait DeleteVirtualEdgeNetworkRouteServerPeerTrait
{
    /**
     * @param DeleteVirtualEdgeNetworkRouteServerPeerRequest $args
     * @return DeleteVirtualEdgeNetworkRouteServerPeerResponse
     */
    public function deleteVirtualEdgeNetworkRouteServerPeer(DeleteVirtualEdgeNetworkRouteServerPeerRequest $args)
    {
        $result = parent::deleteVirtualEdgeNetworkRouteServerPeer($args->toArray());
        return new DeleteVirtualEdgeNetworkRouteServerPeerResponse($result->toArray());
    }
}
