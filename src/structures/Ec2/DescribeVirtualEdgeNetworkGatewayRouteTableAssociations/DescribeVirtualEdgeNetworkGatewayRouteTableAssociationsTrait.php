<?php

namespace Sunaoka\Aws\Structures\Ec2\DescribeVirtualEdgeNetworkGatewayRouteTableAssociations;

trait DescribeVirtualEdgeNetworkGatewayRouteTableAssociationsTrait
{
    /**
     * @param DescribeVirtualEdgeNetworkGatewayRouteTableAssociationsRequest $args
     * @return DescribeVirtualEdgeNetworkGatewayRouteTableAssociationsResponse
     */
    public function describeVirtualEdgeNetworkGatewayRouteTableAssociations(DescribeVirtualEdgeNetworkGatewayRouteTableAssociationsRequest $args)
    {
        $result = parent::describeVirtualEdgeNetworkGatewayRouteTableAssociations($args->toArray());
        return new DescribeVirtualEdgeNetworkGatewayRouteTableAssociationsResponse($result->toArray());
    }
}
