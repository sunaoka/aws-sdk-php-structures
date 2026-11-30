<?php

namespace Sunaoka\Aws\Structures\Ec2\CreateVirtualEdgeNetworkGatewayRouteTable;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $ClientToken
 * @property string $VirtualEdgeNetworkGatewayId
 * @property 'ipv4'|'ipv6'|null $AddressType
 * @property bool|null $DryRun
 * @property list<Shapes\TagSpecification>|null $TagSpecifications
 */
class CreateVirtualEdgeNetworkGatewayRouteTableRequest extends Request
{
    /**
     * @param array{
     *     ClientToken?: string|null,
     *     VirtualEdgeNetworkGatewayId: string,
     *     AddressType?: 'ipv4'|'ipv6'|null,
     *     DryRun?: bool|null,
     *     TagSpecifications?: list<Shapes\TagSpecification>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
