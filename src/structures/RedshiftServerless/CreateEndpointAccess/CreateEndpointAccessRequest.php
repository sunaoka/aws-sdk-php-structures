<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\CreateEndpointAccess;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $endpointName
 * @property list<string> $subnetIds
 * @property string $workgroupName
 * @property list<string>|null $vpcSecurityGroupIds
 * @property string|null $ownerAccount
 */
class CreateEndpointAccessRequest extends Request
{
    /**
     * @param array{
     *     endpointName: string,
     *     subnetIds: list<string>,
     *     workgroupName: string,
     *     vpcSecurityGroupIds?: list<string>|null,
     *     ownerAccount?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
