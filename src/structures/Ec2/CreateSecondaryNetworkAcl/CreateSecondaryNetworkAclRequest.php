<?php

namespace Sunaoka\Aws\Structures\Ec2\CreateSecondaryNetworkAcl;

use Sunaoka\Aws\Structures\Request;

/**
 * @property 'ipv4'|'ipv6'|null $AddressType
 * @property string|null $ClientToken
 * @property bool|null $DryRun
 * @property string $SecondaryNetworkId
 * @property list<Shapes\TagSpecification>|null $TagSpecifications
 */
class CreateSecondaryNetworkAclRequest extends Request
{
    /**
     * @param array{
     *     AddressType?: 'ipv4'|'ipv6'|null,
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
