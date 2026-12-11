<?php

namespace Sunaoka\Aws\Structures\DSQL\CreateCluster\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property PointInTimeSource|null $pointInTime
 */
class ClusterSource extends Shape
{
    /**
     * @param array{pointInTime?: PointInTimeSource|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
