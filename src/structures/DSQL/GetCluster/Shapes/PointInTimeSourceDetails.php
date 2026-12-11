<?php

namespace Sunaoka\Aws\Structures\DSQL\GetCluster\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $sourceClusterArn
 */
class PointInTimeSourceDetails extends Shape
{
    /**
     * @param array{sourceClusterArn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
