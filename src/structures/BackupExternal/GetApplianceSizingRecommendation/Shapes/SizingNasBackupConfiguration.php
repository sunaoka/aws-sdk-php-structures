<?php

namespace Sunaoka\Aws\Structures\BackupExternal\GetApplianceSizingRecommendation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'STANDARD'|'STRUCTURED'|'NON_DEDUPABLE' $DataProfile
 * @property double $InitialFileCountInMillions
 * @property list<SizingBackupRule> $BackupRules
 */
class SizingNasBackupConfiguration extends Shape
{
    /**
     * @param array{
     *     DataProfile: 'STANDARD'|'STRUCTURED'|'NON_DEDUPABLE',
     *     InitialFileCountInMillions: double,
     *     BackupRules: list<SizingBackupRule>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
