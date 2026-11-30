<?php

namespace Sunaoka\Aws\Structures\BackupExternal\CreateResourceProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int<1, 31> $FullBackupAfterDays
 * @property string|null $FullBackupAfterScheduleExpression
 * @property int<1, 255>|null $BackupChannelCount
 * @property string|null $BackupNodeHostName
 * @property int<15, 1440>|null $LogBackupFrequencyInMinutes
 * @property int<0, max>|null $LogRetentionOnHostInHours
 */
class ResourceTargetConfigurationForOracledbDatabase extends Shape
{
    /**
     * @param array{
     *     FullBackupAfterDays: int<1, 31>,
     *     FullBackupAfterScheduleExpression?: string|null,
     *     BackupChannelCount?: int<1, 255>|null,
     *     BackupNodeHostName?: string|null,
     *     LogBackupFrequencyInMinutes?: int<15, 1440>|null,
     *     LogRetentionOnHostInHours?: int<0, max>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
