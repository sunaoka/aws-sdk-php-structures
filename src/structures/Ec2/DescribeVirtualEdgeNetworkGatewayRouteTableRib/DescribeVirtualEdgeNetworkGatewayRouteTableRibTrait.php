<?php

namespace Sunaoka\Aws\Structures\Ec2\DescribeVirtualEdgeNetworkGatewayRouteTableRib;

trait DescribeVirtualEdgeNetworkGatewayRouteTableRibTrait
{
    /**
     * @param DescribeVirtualEdgeNetworkGatewayRouteTableRibRequest $args
     * @return DescribeVirtualEdgeNetworkGatewayRouteTableRibResponse
     */
    public function describeVirtualEdgeNetworkGatewayRouteTableRib(DescribeVirtualEdgeNetworkGatewayRouteTableRibRequest $args)
    {
        $result = parent::describeVirtualEdgeNetworkGatewayRouteTableRib($args->toArray());
        return new DescribeVirtualEdgeNetworkGatewayRouteTableRibResponse($result->toArray());
    }
}
