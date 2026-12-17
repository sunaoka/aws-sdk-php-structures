<?php

namespace Sunaoka\Aws\Structures\Ecs\DescribeCapacityProviders\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int<10, max>|null $storageSizeGiB
 * @property string|null $volumeType
 * @property int<1, max>|null $iops
 * @property int<1, max>|null $throughputMiBps
 */
class ManagedInstancesStorageConfiguration extends Shape
{
    /**
     * @param array{
     *     storageSizeGiB?: int<10, max>|null,
     *     volumeType?: string|null,
     *     iops?: int<1, max>|null,
     *     throughputMiBps?: int<1, max>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
