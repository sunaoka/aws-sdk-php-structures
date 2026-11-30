<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\RestoreTableFromRecoveryPoint\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $tableRestoreRequestId
 * @property string|null $status
 * @property string|null $message
 * @property \Aws\Api\DateTimeResult|null $requestTime
 * @property string|null $namespaceName
 * @property string|null $workgroupName
 * @property string|null $snapshotName
 * @property int|null $progressInMegaBytes
 * @property int|null $totalDataInMegaBytes
 * @property string|null $sourceDatabaseName
 * @property string|null $sourceSchemaName
 * @property string|null $sourceTableName
 * @property string|null $targetDatabaseName
 * @property string|null $targetSchemaName
 * @property string|null $newTableName
 * @property string|null $recoveryPointId
 */
class TableRestoreStatus extends Shape
{
    /**
     * @param array{
     *     tableRestoreRequestId?: string|null,
     *     status?: string|null,
     *     message?: string|null,
     *     requestTime?: \Aws\Api\DateTimeResult|null,
     *     namespaceName?: string|null,
     *     workgroupName?: string|null,
     *     snapshotName?: string|null,
     *     progressInMegaBytes?: int|null,
     *     totalDataInMegaBytes?: int|null,
     *     sourceDatabaseName?: string|null,
     *     sourceSchemaName?: string|null,
     *     sourceTableName?: string|null,
     *     targetDatabaseName?: string|null,
     *     targetSchemaName?: string|null,
     *     newTableName?: string|null,
     *     recoveryPointId?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
