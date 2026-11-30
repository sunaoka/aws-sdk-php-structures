<?php

namespace Sunaoka\Aws\Structures\Ec2\DeleteVirtualEdgeNetworkGateway;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $ClientToken
 * @property string $VirtualEdgeNetworkGatewayId
 * @property bool|null $DryRun
 */
class DeleteVirtualEdgeNetworkGatewayRequest extends Request
{
    /**
     * @param array{
     *     ClientToken?: string|null,
     *     VirtualEdgeNetworkGatewayId: string,
     *     DryRun?: bool|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
