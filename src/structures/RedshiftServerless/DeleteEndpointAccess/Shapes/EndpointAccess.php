<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\DeleteEndpointAccess\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $endpointName
 * @property string|null $endpointStatus
 * @property string|null $workgroupName
 * @property \Aws\Api\DateTimeResult|null $endpointCreateTime
 * @property int|null $port
 * @property string|null $address
 * @property list<string>|null $subnetIds
 * @property list<VpcSecurityGroupMembership>|null $vpcSecurityGroups
 * @property VpcEndpoint|null $vpcEndpoint
 * @property string|null $endpointArn
 */
class EndpointAccess extends Shape
{
    /**
     * @param array{
     *     endpointName?: string|null,
     *     endpointStatus?: string|null,
     *     workgroupName?: string|null,
     *     endpointCreateTime?: \Aws\Api\DateTimeResult|null,
     *     port?: int|null,
     *     address?: string|null,
     *     subnetIds?: list<string>|null,
     *     vpcSecurityGroups?: list<VpcSecurityGroupMembership>|null,
     *     vpcEndpoint?: VpcEndpoint|null,
     *     endpointArn?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
