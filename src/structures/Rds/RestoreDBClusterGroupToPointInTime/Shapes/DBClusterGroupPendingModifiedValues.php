<?php

namespace Sunaoka\Aws\Structures\Rds\RestoreDBClusterGroupToPointInTime\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $EngineVersion
 */
class DBClusterGroupPendingModifiedValues extends Shape
{
    /**
     * @param array{EngineVersion?: string|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
