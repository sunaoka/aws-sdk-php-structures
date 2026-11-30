<?php

namespace Sunaoka\Aws\Structures\Backup\ListRecoveryPointsByBackupVault\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int|null $MoveToColdStorageAfterDays
 * @property int|null $DeleteAfterDays
 * @property bool|null $OptInToArchiveForSupportedResources
 * @property 'DELETE_AFTER_COPY'|'DELETE_AFTER_NEXT_BACKUP'|null $DeleteAfterEvent
 */
class Lifecycle extends Shape
{
    /**
     * @param array{
     *     MoveToColdStorageAfterDays?: int|null,
     *     DeleteAfterDays?: int|null,
     *     OptInToArchiveForSupportedResources?: bool|null,
     *     DeleteAfterEvent?: 'DELETE_AFTER_COPY'|'DELETE_AFTER_NEXT_BACKUP'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
