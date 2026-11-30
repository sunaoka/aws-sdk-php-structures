<?php

namespace Sunaoka\Aws\Structures\BackupExternal\CreateResourceProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'NON_CONSISTENT'|'CRASH_CONSISTENT'|'CRASH_CONSISTENT_FALLBACK_TO_NON_CONSISTENT'|null $BackupConsistency
 * @property ServerFilesystemPostBackupScript|null $PostBackupScript
 * @property ServerFilesystemPreBackupScript|null $PreBackupScript
 */
class ResourceTargetConfigurationForServerFilesystem extends Shape
{
    /**
     * @param array{
     *     BackupConsistency?: 'NON_CONSISTENT'|'CRASH_CONSISTENT'|'CRASH_CONSISTENT_FALLBACK_TO_NON_CONSISTENT'|null,
     *     PostBackupScript?: ServerFilesystemPostBackupScript|null,
     *     PreBackupScript?: ServerFilesystemPreBackupScript|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
