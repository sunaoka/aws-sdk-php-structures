<?php

namespace Sunaoka\Aws\Structures\BackupExternal\GetApplianceSizingRecommendation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int<1, max>|null $Frequency
 * @property 'HOURS'|'DAYS'|'WEEKS'|'MONTHS'|'YEARS'|null $FrequencyUnit
 * @property int<1, 36500>|null $DeleteAfterDays
 * @property bool|null $EnableContinuousBackup
 * @property int<15, 1440>|null $LogBackupFrequencyInMinutes
 */
class SizingBackupRule extends Shape
{
    /**
     * @param array{
     *     Frequency?: int<1, max>|null,
     *     FrequencyUnit?: 'HOURS'|'DAYS'|'WEEKS'|'MONTHS'|'YEARS'|null,
     *     DeleteAfterDays?: int<1, 36500>|null,
     *     EnableContinuousBackup?: bool|null,
     *     LogBackupFrequencyInMinutes?: int<15, 1440>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
