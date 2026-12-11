<?php

namespace Sunaoka\Aws\Structures\DSQL\CreateCluster\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property PointInTimeSourceDetails|null $pointInTime
 */
class ClusterSourceDetails extends Shape
{
    /**
     * @param array{pointInTime?: PointInTimeSourceDetails|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
