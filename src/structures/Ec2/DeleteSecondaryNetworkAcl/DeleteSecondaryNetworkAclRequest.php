<?php

namespace Sunaoka\Aws\Structures\Ec2\DeleteSecondaryNetworkAcl;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $ClientToken
 * @property bool|null $DryRun
 * @property string $SecondaryNetworkAclId
 */
class DeleteSecondaryNetworkAclRequest extends Request
{
    /**
     * @param array{
     *     ClientToken?: string|null,
     *     DryRun?: bool|null,
     *     SecondaryNetworkAclId: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
