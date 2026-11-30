<?php

namespace Sunaoka\Aws\Structures\Ec2\CreateSecondaryNetworkAclAssociation;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $ClientToken
 * @property bool|null $DryRun
 * @property string $SecondaryNetworkAclId
 * @property string $SecondarySubnetId
 * @property list<Shapes\TagSpecification>|null $TagSpecifications
 */
class CreateSecondaryNetworkAclAssociationRequest extends Request
{
    /**
     * @param array{
     *     ClientToken?: string|null,
     *     DryRun?: bool|null,
     *     SecondaryNetworkAclId: string,
     *     SecondarySubnetId: string,
     *     TagSpecifications?: list<Shapes\TagSpecification>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
