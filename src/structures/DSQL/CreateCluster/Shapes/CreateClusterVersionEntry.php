<?php

namespace Sunaoka\Aws\Structures\DSQL\CreateCluster\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $version
 */
class CreateClusterVersionEntry extends Shape
{
    /**
     * @param array{version: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
