<?php

namespace Sunaoka\Aws\Structures\BackupExternal\GetResourceTarget\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $CompatibilityLevel
 * @property string|null $DatabaseName
 * @property string|null $DatabaseIdentifier
 * @property string|null $FilestreamStatus
 * @property string|null $InstanceName
 * @property bool|null $IsSystemDb
 * @property int|null $LogicalSizeInBytes
 * @property 'SIMPLE'|'FULL'|'BULK_LOGGED'|null $RecoveryModel
 * @property string|null $SoftwareVersion
 * @property bool|null $TransparentDataEncryptionEnabled
 */
class ResourceTargetMetadataForMssqlDatabase extends Shape
{
    /**
     * @param array{
     *     CompatibilityLevel?: string|null,
     *     DatabaseName?: string|null,
     *     DatabaseIdentifier?: string|null,
     *     FilestreamStatus?: string|null,
     *     InstanceName?: string|null,
     *     IsSystemDb?: bool|null,
     *     LogicalSizeInBytes?: int|null,
     *     RecoveryModel?: 'SIMPLE'|'FULL'|'BULK_LOGGED'|null,
     *     SoftwareVersion?: string|null,
     *     TransparentDataEncryptionEnabled?: bool|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
