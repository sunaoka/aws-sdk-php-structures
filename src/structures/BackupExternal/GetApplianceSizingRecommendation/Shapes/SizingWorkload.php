<?php

namespace Sunaoka\Aws\Structures\BackupExternal\GetApplianceSizingRecommendation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property double $InitialSizeTiB
 * @property double $ChangeRatePercent
 * @property double $AnnualGrowthRatePercent
 * @property int<120, 52560000>|null $CompletionWindowMinutes
 * @property bool|null $EnableCopyToCloud
 * @property SizingBackupConfiguration $BackupConfiguration
 */
class SizingWorkload extends Shape
{
    /**
     * @param array{
     *     InitialSizeTiB: double,
     *     ChangeRatePercent: double,
     *     AnnualGrowthRatePercent: double,
     *     CompletionWindowMinutes?: int<120, 52560000>|null,
     *     EnableCopyToCloud?: bool|null,
     *     BackupConfiguration: SizingBackupConfiguration
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
