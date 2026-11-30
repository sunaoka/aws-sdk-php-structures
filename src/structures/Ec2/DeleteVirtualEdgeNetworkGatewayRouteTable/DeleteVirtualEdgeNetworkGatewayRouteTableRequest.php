<?php

namespace Sunaoka\Aws\Structures\Ec2\DeleteVirtualEdgeNetworkGatewayRouteTable;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $ClientToken
 * @property string $VirtualEdgeNetworkGatewayRouteTableId
 * @property bool|null $DryRun
 */
class DeleteVirtualEdgeNetworkGatewayRouteTableRequest extends Request
{
    /**
     * @param array{
     *     ClientToken?: string|null,
     *     VirtualEdgeNetworkGatewayRouteTableId: string,
     *     DryRun?: bool|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
