<?php

namespace Sunaoka\Aws\Structures\Ec2\DeleteVirtualEdgeNetworkGatewayRoutes;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $VirtualEdgeNetworkGatewayRouteTableId
 * @property bool|null $DryRun
 * @property list<string>|null $Ipv4DestinationCidrBlocks
 * @property list<string>|null $Ipv6DestinationCidrBlocks
 */
class DeleteVirtualEdgeNetworkGatewayRoutesRequest extends Request
{
    /**
     * @param array{
     *     VirtualEdgeNetworkGatewayRouteTableId: string,
     *     DryRun?: bool|null,
     *     Ipv4DestinationCidrBlocks?: list<string>|null,
     *     Ipv6DestinationCidrBlocks?: list<string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
