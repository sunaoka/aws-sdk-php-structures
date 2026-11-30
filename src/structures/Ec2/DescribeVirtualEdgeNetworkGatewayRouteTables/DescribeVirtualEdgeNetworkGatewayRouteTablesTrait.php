<?php

namespace Sunaoka\Aws\Structures\Ec2\DescribeVirtualEdgeNetworkGatewayRouteTables;

trait DescribeVirtualEdgeNetworkGatewayRouteTablesTrait
{
    /**
     * @param DescribeVirtualEdgeNetworkGatewayRouteTablesRequest $args
     * @return DescribeVirtualEdgeNetworkGatewayRouteTablesResponse
     */
    public function describeVirtualEdgeNetworkGatewayRouteTables(DescribeVirtualEdgeNetworkGatewayRouteTablesRequest $args)
    {
        $result = parent::describeVirtualEdgeNetworkGatewayRouteTables($args->toArray());
        return new DescribeVirtualEdgeNetworkGatewayRouteTablesResponse($result->toArray());
    }
}
