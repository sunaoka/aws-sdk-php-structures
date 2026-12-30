<?php

namespace Sunaoka\Aws\Structures\mgn\ListNetworkMigrationMapperSegmentConstructs\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property SubnetConfiguration|null $subnet
 */
class ResourceConfiguration extends Shape
{
    /**
     * @param array{subnet?: SubnetConfiguration|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
