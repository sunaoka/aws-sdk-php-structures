<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\DescribeWorkspaceSnapshots\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<SnapshotPropertyDifference>|null $PropertyDifferences
 */
class SnapshotProperties extends Shape
{
    /**
     * @param array{PropertyDifferences?: list<SnapshotPropertyDifference>|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
