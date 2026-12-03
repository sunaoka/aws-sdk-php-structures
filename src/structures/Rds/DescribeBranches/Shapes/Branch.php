<?php

namespace Sunaoka\Aws\Structures\Rds\DescribeBranches\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $BranchArn
 * @property \Aws\Api\DateTimeResult|null $BranchCreateTime
 * @property \Aws\Api\DateTimeResult|null $BranchExpiryTime
 * @property string|null $BranchName
 * @property string|null $BranchResourceId
 * @property string|null $DBClusterParameterGroup
 * @property string|null $DBSubnetGroup
 * @property string|null $Endpoint
 * @property string|null $Engine
 * @property string|null $EngineVersion
 * @property bool|null $HttpEndpointEnabled
 * @property bool|null $IAMDatabaseAuthenticationEnabled
 * @property bool|null $InternetAccessGatewayEnabled
 * @property int|null $Port
 * @property string|null $RootArn
 * @property BranchScalingConfiguration|null $ScalingConfiguration
 * @property string|null $SourceArn
 * @property 'creating'|'available'|'deleting'|'failed'|'insufficient-capacity'|'incompatible-network'|null $Status
 * @property list<Tag>|null $TagList
 * @property int|null $TtlSeconds
 * @property list<VpcSecurityGroupMembership>|null $VpcSecurityGroups
 */
class Branch extends Shape
{
    /**
     * @param array{
     *     BranchArn?: string|null,
     *     BranchCreateTime?: \Aws\Api\DateTimeResult|null,
     *     BranchExpiryTime?: \Aws\Api\DateTimeResult|null,
     *     BranchName?: string|null,
     *     BranchResourceId?: string|null,
     *     DBClusterParameterGroup?: string|null,
     *     DBSubnetGroup?: string|null,
     *     Endpoint?: string|null,
     *     Engine?: string|null,
     *     EngineVersion?: string|null,
     *     HttpEndpointEnabled?: bool|null,
     *     IAMDatabaseAuthenticationEnabled?: bool|null,
     *     InternetAccessGatewayEnabled?: bool|null,
     *     Port?: int|null,
     *     RootArn?: string|null,
     *     ScalingConfiguration?: BranchScalingConfiguration|null,
     *     SourceArn?: string|null,
     *     Status?: 'creating'|'available'|'deleting'|'failed'|'insufficient-capacity'|'incompatible-network'|null,
     *     TagList?: list<Tag>|null,
     *     TtlSeconds?: int|null,
     *     VpcSecurityGroups?: list<VpcSecurityGroupMembership>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
