<?php

namespace Sunaoka\Aws\Structures\Ec2\CreateVirtualEdgeNetworkRouteServerPeer;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $ClientToken
 * @property int $AmazonSideAsn
 * @property Shapes\VirtualEdgeNetworkRouteServerPeerBgpOptionsRequest $BgpOptions
 * @property bool|null $DryRun
 * @property string|null $Ipv4PeerAddressRange
 * @property string|null $Ipv6PeerAddressRange
 * @property string $SecondarySubnetId
 * @property list<Shapes\TagSpecification>|null $TagSpecifications
 * @property 'endpoint-1'|'endpoint-2'|null $RouteServerEndpoint
 */
class CreateVirtualEdgeNetworkRouteServerPeerRequest extends Request
{
    /**
     * @param array{
     *     ClientToken?: string|null,
     *     AmazonSideAsn: int,
     *     BgpOptions: Shapes\VirtualEdgeNetworkRouteServerPeerBgpOptionsRequest,
     *     DryRun?: bool|null,
     *     Ipv4PeerAddressRange?: string|null,
     *     Ipv6PeerAddressRange?: string|null,
     *     SecondarySubnetId: string,
     *     TagSpecifications?: list<Shapes\TagSpecification>|null,
     *     RouteServerEndpoint?: 'endpoint-1'|'endpoint-2'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
