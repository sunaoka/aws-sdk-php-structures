<?php

namespace Sunaoka\Aws\Structures\Ec2\CreateVirtualEdgeNetworkGateway;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $ClientToken
 * @property bool|null $DryRun
 * @property string $SecondaryNetworkId
 * @property list<Shapes\TagSpecification>|null $TagSpecifications
 */
class CreateVirtualEdgeNetworkGatewayRequest extends Request
{
    /**
     * @param array{
     *     ClientToken?: string|null,
     *     DryRun?: bool|null,
     *     SecondaryNetworkId: string,
     *     TagSpecifications?: list<Shapes\TagSpecification>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
