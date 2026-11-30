<?php

namespace Sunaoka\Aws\Structures\Ec2\DeleteSecondaryNetworkAclAssociation;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $ClientToken
 * @property bool|null $DryRun
 * @property string $SecondaryNetworkAclAssociationId
 */
class DeleteSecondaryNetworkAclAssociationRequest extends Request
{
    /**
     * @param array{
     *     ClientToken?: string|null,
     *     DryRun?: bool|null,
     *     SecondaryNetworkAclAssociationId: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
