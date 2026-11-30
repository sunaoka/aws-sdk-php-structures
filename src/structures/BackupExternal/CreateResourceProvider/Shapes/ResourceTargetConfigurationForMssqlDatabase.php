<?php

namespace Sunaoka\Aws\Structures\BackupExternal\CreateResourceProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int<1, 31> $FullBackupAfterDays
 * @property string|null $FullBackupAfterScheduleExpression
 * @property int<1, 8>|null $BackupStreamCount
 * @property bool $IsCopyOnlyFull
 * @property int<15, 1440>|null $LogBackupFrequencyInMinutes
 */
class ResourceTargetConfigurationForMssqlDatabase extends Shape
{
    /**
     * @param array{
     *     FullBackupAfterDays: int<1, 31>,
     *     FullBackupAfterScheduleExpression?: string|null,
     *     BackupStreamCount?: int<1, 8>|null,
     *     IsCopyOnlyFull: bool,
     *     LogBackupFrequencyInMinutes?: int<15, 1440>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
