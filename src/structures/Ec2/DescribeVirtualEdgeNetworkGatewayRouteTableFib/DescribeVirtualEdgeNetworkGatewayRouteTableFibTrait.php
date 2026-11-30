<?php

namespace Sunaoka\Aws\Structures\Ec2\DescribeVirtualEdgeNetworkGatewayRouteTableFib;

trait DescribeVirtualEdgeNetworkGatewayRouteTableFibTrait
{
    /**
     * @param DescribeVirtualEdgeNetworkGatewayRouteTableFibRequest $args
     * @return DescribeVirtualEdgeNetworkGatewayRouteTableFibResponse
     */
    public function describeVirtualEdgeNetworkGatewayRouteTableFib(DescribeVirtualEdgeNetworkGatewayRouteTableFibRequest $args)
    {
        $result = parent::describeVirtualEdgeNetworkGatewayRouteTableFib($args->toArray());
        return new DescribeVirtualEdgeNetworkGatewayRouteTableFibResponse($result->toArray());
    }
}
