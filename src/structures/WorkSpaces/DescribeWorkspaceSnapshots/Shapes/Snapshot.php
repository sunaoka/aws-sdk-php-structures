<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\DescribeWorkspaceSnapshots\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property \Aws\Api\DateTimeResult|null $SnapshotTime
 * @property \Aws\Api\DateTimeResult|null $ExpirationTime
 * @property SnapshotProperties|null $SnapshotProperties
 */
class Snapshot extends Shape
{
    /**
     * @param array{
     *     SnapshotTime?: \Aws\Api\DateTimeResult|null,
     *     ExpirationTime?: \Aws\Api\DateTimeResult|null,
     *     SnapshotProperties?: SnapshotProperties|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
