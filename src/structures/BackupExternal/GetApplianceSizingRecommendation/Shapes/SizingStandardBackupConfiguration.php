<?php

namespace Sunaoka\Aws\Structures\BackupExternal\GetApplianceSizingRecommendation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<SizingBackupRule> $BackupRules
 */
class SizingStandardBackupConfiguration extends Shape
{
    /**
     * @param array{BackupRules: list<SizingBackupRule>} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
