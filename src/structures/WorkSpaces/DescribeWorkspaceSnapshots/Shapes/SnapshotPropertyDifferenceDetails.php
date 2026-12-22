<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\DescribeWorkspaceSnapshots\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property InstalledApplicationsDifference|null $InstalledApplications
 */
class SnapshotPropertyDifferenceDetails extends Shape
{
    /**
     * @param array{InstalledApplications?: InstalledApplicationsDifference|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
