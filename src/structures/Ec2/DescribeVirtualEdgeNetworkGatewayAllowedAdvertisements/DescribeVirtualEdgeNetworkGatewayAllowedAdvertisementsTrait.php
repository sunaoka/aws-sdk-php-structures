<?php

namespace Sunaoka\Aws\Structures\Ec2\DescribeVirtualEdgeNetworkGatewayAllowedAdvertisements;

trait DescribeVirtualEdgeNetworkGatewayAllowedAdvertisementsTrait
{
    /**
     * @param DescribeVirtualEdgeNetworkGatewayAllowedAdvertisementsRequest $args
     * @return DescribeVirtualEdgeNetworkGatewayAllowedAdvertisementsResponse
     */
    public function describeVirtualEdgeNetworkGatewayAllowedAdvertisements(DescribeVirtualEdgeNetworkGatewayAllowedAdvertisementsRequest $args)
    {
        $result = parent::describeVirtualEdgeNetworkGatewayAllowedAdvertisements($args->toArray());
        return new DescribeVirtualEdgeNetworkGatewayAllowedAdvertisementsResponse($result->toArray());
    }
}
