<?php

namespace Sunaoka\Aws\Structures\Ec2\DescribeVirtualEdgeNetworkRouteServerPeers;

trait DescribeVirtualEdgeNetworkRouteServerPeersTrait
{
    /**
     * @param DescribeVirtualEdgeNetworkRouteServerPeersRequest $args
     * @return DescribeVirtualEdgeNetworkRouteServerPeersResponse
     */
    public function describeVirtualEdgeNetworkRouteServerPeers(DescribeVirtualEdgeNetworkRouteServerPeersRequest $args)
    {
        $result = parent::describeVirtualEdgeNetworkRouteServerPeers($args->toArray());
        return new DescribeVirtualEdgeNetworkRouteServerPeersResponse($result->toArray());
    }
}
