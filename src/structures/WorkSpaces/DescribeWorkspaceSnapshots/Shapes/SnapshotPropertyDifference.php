<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\DescribeWorkspaceSnapshots\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'INSTALLED_APPLICATIONS'|'PROTOCOL_COMPATIBILITY'|'FIRMWARE_COMPATIBILITY'|null $PropertyName
 * @property SnapshotPropertyDifferenceDetails|null $Details
 */
class SnapshotPropertyDifference extends Shape
{
    /**
     * @param array{
     *     PropertyName?: 'INSTALLED_APPLICATIONS'|'PROTOCOL_COMPATIBILITY'|'FIRMWARE_COMPATIBILITY'|null,
     *     Details?: SnapshotPropertyDifferenceDetails|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
