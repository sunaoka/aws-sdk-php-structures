<?php

namespace Sunaoka\Aws\Structures\Rds\RestoreDBClusterGroupFromSnapshot;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $DBClusterGroupIdentifier
 * @property Shapes\MemberClusterProvisioningConfiguration|null $MemberClusterProvisioningConfiguration
 * @property list<Shapes\MemberClusterOverride>|null $MemberClusterOverrides
 * @property string|null $PreferredMaintenanceWindow
 * @property bool|null $CopyTagsToSnapshot
 * @property string|null $PreferredBackupWindow
 * @property int|null $BackupRetentionPeriod
 * @property bool|null $DeletionProtection
 * @property bool|null $EnableRouting
 * @property Shapes\RoutingEndpointConfiguration|null $RoutingEndpointConfiguration
 * @property list<Shapes\Tag>|null $Tags
 * @property list<Shapes\TagSpecification>|null $TagSpecifications
 * @property string|null $AdminUsername
 * @property string|null $AdminUserPassword
 * @property string $DBClusterGroupSnapshotIdentifier
 */
class RestoreDBClusterGroupFromSnapshotRequest extends Request
{
    /**
     * @param array{
     *     DBClusterGroupIdentifier: string,
     *     MemberClusterProvisioningConfiguration?: Shapes\MemberClusterProvisioningConfiguration|null,
     *     MemberClusterOverrides?: list<Shapes\MemberClusterOverride>|null,
     *     PreferredMaintenanceWindow?: string|null,
     *     CopyTagsToSnapshot?: bool|null,
     *     PreferredBackupWindow?: string|null,
     *     BackupRetentionPeriod?: int|null,
     *     DeletionProtection?: bool|null,
     *     EnableRouting?: bool|null,
     *     RoutingEndpointConfiguration?: Shapes\RoutingEndpointConfiguration|null,
     *     Tags?: list<Shapes\Tag>|null,
     *     TagSpecifications?: list<Shapes\TagSpecification>|null,
     *     AdminUsername?: string|null,
     *     AdminUserPassword?: string|null,
     *     DBClusterGroupSnapshotIdentifier: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
