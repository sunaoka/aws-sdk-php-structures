<?php

namespace Sunaoka\Aws\Structures\Ec2\DescribeVirtualEdgeNetworkGatewayRoutes;

trait DescribeVirtualEdgeNetworkGatewayRoutesTrait
{
    /**
     * @param DescribeVirtualEdgeNetworkGatewayRoutesRequest $args
     * @return DescribeVirtualEdgeNetworkGatewayRoutesResponse
     */
    public function describeVirtualEdgeNetworkGatewayRoutes(DescribeVirtualEdgeNetworkGatewayRoutesRequest $args)
    {
        $result = parent::describeVirtualEdgeNetworkGatewayRoutes($args->toArray());
        return new DescribeVirtualEdgeNetworkGatewayRoutesResponse($result->toArray());
    }
}
