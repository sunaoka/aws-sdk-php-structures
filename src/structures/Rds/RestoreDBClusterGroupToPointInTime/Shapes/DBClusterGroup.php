<?php

namespace Sunaoka\Aws\Structures\Rds\RestoreDBClusterGroupToPointInTime\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $DBClusterGroupIdentifier
 * @property string|null $DBClusterGroupResourceId
 * @property string|null $DBClusterGroupArn
 * @property 'creating'|'available'|'deleting'|'modifying'|'incompatible-restore'|'upgrading'|null $Status
 * @property string|null $Engine
 * @property string|null $MinEngineVersion
 * @property string|null $MaxEngineVersion
 * @property DBClusterGroupPendingModifiedValues|null $PendingModifiedValues
 * @property string|null $PreferredMaintenanceWindow
 * @property bool|null $CopyTagsToSnapshot
 * @property string|null $PreferredBackupWindow
 * @property int|null $BackupRetentionPeriod
 * @property \Aws\Api\DateTimeResult|null $EarliestRestorableTime
 * @property \Aws\Api\DateTimeResult|null $LatestRestorableTime
 * @property \Aws\Api\DateTimeResult|null $DBClusterGroupCreateTime
 * @property bool|null $DeletionProtection
 * @property bool|null $RoutingEnabled
 * @property RoutingEndpointConfigurationInfo|null $RoutingEndpointConfigurationInfo
 * @property list<Tag>|null $TagList
 * @property list<DBClusterGroupMember>|null $DBClusterGroupMembers
 * @property string|null $AdminUsername
 */
class DBClusterGroup extends Shape
{
    /**
     * @param array{
     *     DBClusterGroupIdentifier?: string|null,
     *     DBClusterGroupResourceId?: string|null,
     *     DBClusterGroupArn?: string|null,
     *     Status?: 'creating'|'available'|'deleting'|'modifying'|'incompatible-restore'|'upgrading'|null,
     *     Engine?: string|null,
     *     MinEngineVersion?: string|null,
     *     MaxEngineVersion?: string|null,
     *     PendingModifiedValues?: DBClusterGroupPendingModifiedValues|null,
     *     PreferredMaintenanceWindow?: string|null,
     *     CopyTagsToSnapshot?: bool|null,
     *     PreferredBackupWindow?: string|null,
     *     BackupRetentionPeriod?: int|null,
     *     EarliestRestorableTime?: \Aws\Api\DateTimeResult|null,
     *     LatestRestorableTime?: \Aws\Api\DateTimeResult|null,
     *     DBClusterGroupCreateTime?: \Aws\Api\DateTimeResult|null,
     *     DeletionProtection?: bool|null,
     *     RoutingEnabled?: bool|null,
     *     RoutingEndpointConfigurationInfo?: RoutingEndpointConfigurationInfo|null,
     *     TagList?: list<Tag>|null,
     *     DBClusterGroupMembers?: list<DBClusterGroupMember>|null,
     *     AdminUsername?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
