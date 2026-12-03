<?php

namespace Sunaoka\Aws\Structures\Rds\DescribeDBClusterGroupSnapshots\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $DBClusterGroupSnapshotIdentifier
 * @property string|null $DBClusterGroupIdentifier
 * @property string|null $DBClusterGroupResourceId
 * @property string|null $DBClusterGroupSnapshotArn
 * @property 'manual'|'automated'|'awsbackup'|null $SnapshotType
 * @property \Aws\Api\DateTimeResult|null $SnapshotCreateTime
 * @property 'aurora-postgresql'|'aurora-mysql'|null $Engine
 * @property 'available'|'creating'|'deleting'|'failed'|null $Status
 * @property \Aws\Api\DateTimeResult|null $SnapshotDatabaseTime
 * @property list<DBClusterGroupMemberSnapshot>|null $DBClusterGroupMemberSnapshots
 * @property int|null $BackupRetentionPeriod
 * @property string|null $PreferredBackupWindow
 * @property string|null $AdminUsername
 * @property list<Tag>|null $TagList
 */
class DBClusterGroupSnapshot extends Shape
{
    /**
     * @param array{
     *     DBClusterGroupSnapshotIdentifier?: string|null,
     *     DBClusterGroupIdentifier?: string|null,
     *     DBClusterGroupResourceId?: string|null,
     *     DBClusterGroupSnapshotArn?: string|null,
     *     SnapshotType?: 'manual'|'automated'|'awsbackup'|null,
     *     SnapshotCreateTime?: \Aws\Api\DateTimeResult|null,
     *     Engine?: 'aurora-postgresql'|'aurora-mysql'|null,
     *     Status?: 'available'|'creating'|'deleting'|'failed'|null,
     *     SnapshotDatabaseTime?: \Aws\Api\DateTimeResult|null,
     *     DBClusterGroupMemberSnapshots?: list<DBClusterGroupMemberSnapshot>|null,
     *     BackupRetentionPeriod?: int|null,
     *     PreferredBackupWindow?: string|null,
     *     AdminUsername?: string|null,
     *     TagList?: list<Tag>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
