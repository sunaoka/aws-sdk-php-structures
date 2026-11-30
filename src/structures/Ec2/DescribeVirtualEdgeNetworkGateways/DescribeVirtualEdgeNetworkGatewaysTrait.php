<?php

namespace Sunaoka\Aws\Structures\Ec2\DescribeVirtualEdgeNetworkGateways;

trait DescribeVirtualEdgeNetworkGatewaysTrait
{
    /**
     * @param DescribeVirtualEdgeNetworkGatewaysRequest $args
     * @return DescribeVirtualEdgeNetworkGatewaysResponse
     */
    public function describeVirtualEdgeNetworkGateways(DescribeVirtualEdgeNetworkGatewaysRequest $args)
    {
        $result = parent::describeVirtualEdgeNetworkGateways($args->toArray());
        return new DescribeVirtualEdgeNetworkGatewaysResponse($result->toArray());
    }
}
