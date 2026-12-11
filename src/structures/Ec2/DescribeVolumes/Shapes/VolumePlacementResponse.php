<?php

namespace Sunaoka\Aws\Structures\Ec2\DescribeVolumes\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $GroupId
 * @property int|null $PartitionNumber
 */
class VolumePlacementResponse extends Shape
{
    /**
     * @param array{
     *     GroupId?: string|null,
     *     PartitionNumber?: int|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
