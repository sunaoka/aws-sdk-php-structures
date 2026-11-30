<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\RestoreTableFromRecoveryPoint;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $namespaceName
 * @property string $workgroupName
 * @property string $recoveryPointId
 * @property string $sourceDatabaseName
 * @property string|null $sourceSchemaName
 * @property string $sourceTableName
 * @property string|null $targetDatabaseName
 * @property string|null $targetSchemaName
 * @property string $newTableName
 * @property bool|null $activateCaseSensitiveIdentifier
 */
class RestoreTableFromRecoveryPointRequest extends Request
{
    /**
     * @param array{
     *     namespaceName: string,
     *     workgroupName: string,
     *     recoveryPointId: string,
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
