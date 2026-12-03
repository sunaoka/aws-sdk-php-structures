<?php

namespace Sunaoka\Aws\Structures\Rds\DescribeDBClusterGroupAutomatedBackups\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'aurora-postgresql'|'aurora-mysql'|null $Engine
 * @property string|null $DBClusterGroupAutomatedBackupArn
 * @property string|null $DBClusterGroupArn
 * @property string|null $DBClusterGroupIdentifier
 * @property string|null $DBClusterGroupResourceId
 * @property RestoreWindow|null $RestoreWindow
 * @property string|null $Region
 * @property 'active'|'retained'|'deleting'|'creating'|null $Status
 * @property int|null $BackupRetentionPeriod
 * @property string|null $PreferredBackupWindow
 * @property \Aws\Api\DateTimeResult|null $DBClusterGroupCreateTime
 * @property list<Tag>|null $TagList
 */
class DBClusterGroupAutomatedBackup extends Shape
{
    /**
     * @param array{
     *     Engine?: 'aurora-postgresql'|'aurora-mysql'|null,
     *     DBClusterGroupAutomatedBackupArn?: string|null,
     *     DBClusterGroupArn?: string|null,
     *     DBClusterGroupIdentifier?: string|null,
     *     DBClusterGroupResourceId?: string|null,
     *     RestoreWindow?: RestoreWindow|null,
     *     Region?: string|null,
     *     Status?: 'active'|'retained'|'deleting'|'creating'|null,
     *     BackupRetentionPeriod?: int|null,
     *     PreferredBackupWindow?: string|null,
     *     DBClusterGroupCreateTime?: \Aws\Api\DateTimeResult|null,
     *     TagList?: list<Tag>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
