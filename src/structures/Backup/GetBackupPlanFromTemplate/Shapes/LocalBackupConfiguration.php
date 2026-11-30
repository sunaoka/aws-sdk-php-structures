<?php

namespace Sunaoka\Aws\Structures\Backup\GetBackupPlanFromTemplate\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property bool|null $BackupToLocalVaultOnly
 * @property int $DeleteAfterDays
 * @property bool|null $DeleteAfterNextBackup
 */
class LocalBackupConfiguration extends Shape
{
    /**
     * @param array{
     *     BackupToLocalVaultOnly?: bool|null,
     *     DeleteAfterDays: int,
     *     DeleteAfterNextBackup?: bool|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
