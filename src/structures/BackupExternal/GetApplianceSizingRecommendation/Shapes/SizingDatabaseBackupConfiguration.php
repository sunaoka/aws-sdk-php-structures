<?php

namespace Sunaoka\Aws\Structures\BackupExternal\GetApplianceSizingRecommendation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<SizingBackupRule> $BackupRules
 * @property int<1, 31> $FullBackupAfterDays
 * @property double|null $LogChangeRatePercent
 */
class SizingDatabaseBackupConfiguration extends Shape
{
    /**
     * @param array{
     *     BackupRules: list<SizingBackupRule>,
     *     FullBackupAfterDays: int<1, 31>,
     *     LogChangeRatePercent?: double|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
