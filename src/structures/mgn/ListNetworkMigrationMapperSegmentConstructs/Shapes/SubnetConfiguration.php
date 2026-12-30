<?php

namespace Sunaoka\Aws\Structures\mgn\ListNetworkMigrationMapperSegmentConstructs\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $availabilityZoneID
 */
class SubnetConfiguration extends Shape
{
    /**
     * @param array{availabilityZoneID?: string|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
