<?php

namespace Sunaoka\Aws\Structures\BackupExternal\UpdateResourceProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'APP_CONSISTENT_FALLBACK_TO_CRASH_CONSISTENT'|'APP_CONSISTENT'|'CRASH_CONSISTENT'|null $BackupConsistency
 */
class ResourceTargetConfigurationForVmwareVm extends Shape
{
    /**
     * @param array{BackupConsistency?: 'APP_CONSISTENT_FALLBACK_TO_CRASH_CONSISTENT'|'APP_CONSISTENT'|'CRASH_CONSISTENT'|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
