<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\RestoreTableFromSnapshot;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $namespaceName
 * @property string $workgroupName
 * @property string $snapshotName
 * @property string $sourceDatabaseName
 * @property string|null $sourceSchemaName
 * @property string $sourceTableName
 * @property string|null $targetDatabaseName
 * @property string|null $targetSchemaName
 * @property string $newTableName
 * @property bool|null $activateCaseSensitiveIdentifier
 */
class RestoreTableFromSnapshotRequest extends Request
{
    /**
     * @param array{
     *     namespaceName: string,
     *     workgroupName: string,
     *     snapshotName: string,
     *     sourceDatabaseName: string,
     *     sourceSchemaName?: string|null,
     *     sourceTableName: string,
     *     targetDatabaseName?: string|null,
     *     targetSchemaName?: string|null,
     *     newTableName: string,
     *     activateCaseSensitiveIdentifier?: bool|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
