<?php

namespace Sunaoka\Aws\Structures\BackupExternal\GetResourceTarget\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $DatabaseName
 * @property string|null $DatabaseIdentifier
 * @property int|null $LogicalSizeInBytes
 * @property string|null $SoftwareVersion
 * @property bool|null $TransparentDataEncryptionEnabled
 */
class ResourceTargetMetadataForOracledbDatabase extends Shape
{
    /**
     * @param array{
     *     DatabaseName?: string|null,
     *     DatabaseIdentifier?: string|null,
     *     LogicalSizeInBytes?: int|null,
     *     SoftwareVersion?: string|null,
     *     TransparentDataEncryptionEnabled?: bool|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
