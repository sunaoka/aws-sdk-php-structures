<?php

namespace Sunaoka\Aws\Structures\DSQL\CreateCluster\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $sourceClusterIdentifier
 * @property PointInTimeTarget $target
 */
class PointInTimeSource extends Shape
{
    /**
     * @param array{
     *     sourceClusterIdentifier: string,
     *     target: PointInTimeTarget
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
