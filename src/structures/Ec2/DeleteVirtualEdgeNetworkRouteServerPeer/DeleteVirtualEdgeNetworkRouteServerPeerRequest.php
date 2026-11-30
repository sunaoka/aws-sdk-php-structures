<?php

namespace Sunaoka\Aws\Structures\Ec2\DeleteVirtualEdgeNetworkRouteServerPeer;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $ClientToken
 * @property string $VirtualEdgeNetworkRouteServerPeerId
 * @property bool|null $DryRun
 */
class DeleteVirtualEdgeNetworkRouteServerPeerRequest extends Request
{
    /**
     * @param array{
     *     ClientToken?: string|null,
     *     VirtualEdgeNetworkRouteServerPeerId: string,
     *     DryRun?: bool|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
