<?php

namespace Sunaoka\Aws\Structures\Ec2\DeleteVirtualEdgeNetworkGatewayAllowedAdvertisement;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $VirtualEdgeNetworkGatewayId
 * @property bool|null $DryRun
 * @property string|null $Ipv4CidrBlock
 * @property string|null $Ipv6CidrBlock
 */
class DeleteVirtualEdgeNetworkGatewayAllowedAdvertisementRequest extends Request
{
    /**
     * @param array{
     *     VirtualEdgeNetworkGatewayId: string,
     *     DryRun?: bool|null,
     *     Ipv4CidrBlock?: string|null,
     *     Ipv6CidrBlock?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
