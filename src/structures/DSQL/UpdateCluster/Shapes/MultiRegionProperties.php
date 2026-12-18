<?php

namespace Sunaoka\Aws\Structures\DSQL\UpdateCluster\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $witnessRegion
 * @property list<string>|null $clusters
 * @property bool|null $multiRegionEnabled
 */
class MultiRegionProperties extends Shape
{
    /**
     * @param array{
     *     witnessRegion?: string|null,
     *     clusters?: list<string>|null,
     *     multiRegionEnabled?: bool|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
