<?php

namespace Sunaoka\Aws\Structures\Ec2\CreateVirtualEdgeNetworkGatewayAllowedAdvertisement;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $VirtualEdgeNetworkGatewayId
 * @property bool|null $DryRun
 * @property string|null $IpamPoolId
 * @property string|null $Ipv4CidrBlock
 * @property int|null $Ipv4NetmaskLength
 * @property string|null $Ipv6CidrBlock
 * @property int|null $Ipv6NetmaskLength
 * @property list<'internet'|'aws-global-network'>|null $Types
 */
class CreateVirtualEdgeNetworkGatewayAllowedAdvertisementRequest extends Request
{
    /**
     * @param array{
     *     VirtualEdgeNetworkGatewayId: string,
     *     DryRun?: bool|null,
     *     IpamPoolId?: string|null,
     *     Ipv4CidrBlock?: string|null,
     *     Ipv4NetmaskLength?: int|null,
     *     Ipv6CidrBlock?: string|null,
     *     Ipv6NetmaskLength?: int|null,
     *     Types?: list<'internet'|'aws-global-network'>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
